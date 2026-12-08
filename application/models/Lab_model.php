<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

// Lab page: one intro row, the machines, and the captioned photos of each machine
class Lab_model extends CI_Model
{
	const IMAGE_DIR = 'assets/front/lab-image/';

	// Creates the lab tables on first use and fills them with the laboratory's initial content.
	// Returns false when the tables are missing and cannot be created.
	public function ensure_tables()
	{
		if ($this->db->table_exists('ju_lab_machine') && $this->db->table_exists('ju_lab_machine_image') && $this->db->table_exists('ju_lab_page')) {
			return true;
		}
		$seed = !$this->db->table_exists('ju_lab_machine');
		$dbDebug = $this->db->db_debug;
		$this->db->db_debug = false;
		try {
			$created = (bool) $this->db->query("CREATE TABLE IF NOT EXISTS ju_lab_page (
					id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
					title VARCHAR(255) NOT NULL,
					intro MEDIUMTEXT NULL
				) DEFAULT CHARSET=utf8")
				&& (bool) $this->db->query("CREATE TABLE IF NOT EXISTS ju_lab_machine (
					id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
					title VARCHAR(255) NOT NULL,
					content MEDIUMTEXT NULL,
					sortOrder INT NOT NULL DEFAULT 0,
					publisher TINYINT NOT NULL DEFAULT 1,
					created DATETIME NULL
				) DEFAULT CHARSET=utf8")
				&& (bool) $this->db->query("CREATE TABLE IF NOT EXISTS ju_lab_machine_image (
					id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
					machineId INT NOT NULL,
					image VARCHAR(255) NOT NULL,
					caption VARCHAR(500) NULL,
					sortOrder INT NOT NULL DEFAULT 0,
					KEY machineId (machineId)
				) DEFAULT CHARSET=utf8");
		} catch (Throwable $e) {
			$created = false;
		}
		$this->db->db_debug = $dbDebug;
		// table_exists() answers from a per-request cache, which still lists the tables as missing
		unset($this->db->data_cache['table_names']);
		if ($created && $seed) {
			$this->seed();
		}
		return $created;
	}

	public function get_page()
	{
		$page = $this->db->query("SELECT * FROM ju_lab_page ORDER BY id ASC LIMIT 1")->row();
		if (!$page) {
			$page = (object) ['id' => null, 'title' => 'Laboratory', 'intro' => ''];
		}
		return $page;
	}

	public function save_page($title, $intro)
	{
		$page = $this->get_page();
		$data = ['title' => $title, 'intro' => $intro];
		if ($page->id) {
			$this->db->where('id', $page->id)->update('ju_lab_page', $data);
		} else {
			$this->db->insert('ju_lab_page', $data);
		}
	}

	// Machines in display order, each with its ->images
	public function get_machines($publishedOnly = false)
	{
		$where = $publishedOnly ? "WHERE publisher = 1" : "";
		$machines = $this->db->query("SELECT * FROM ju_lab_machine $where ORDER BY sortOrder ASC, id ASC")->result();
		$images = [];
		foreach ($this->db->query("SELECT * FROM ju_lab_machine_image ORDER BY sortOrder ASC, id ASC")->result() as $image) {
			$images[$image->machineId][] = $image;
		}
		foreach ($machines as $machine) {
			$machine->images = isset($images[$machine->id]) ? $images[$machine->id] : [];
		}
		return $machines;
	}

	public function get_machine($id)
	{
		$machine = $this->db->query("SELECT * FROM ju_lab_machine WHERE id = ?", [(int) $id])->row();
		if ($machine) {
			$machine->images = $this->db->query("SELECT * FROM ju_lab_machine_image WHERE machineId = ? ORDER BY sortOrder ASC, id ASC", [(int) $id])->result();
		}
		return $machine;
	}

	public function next_machine_order()
	{
		return (int) $this->db->query("SELECT MAX(sortOrder) AS lastOrder FROM ju_lab_machine")->row()->lastOrder + 1;
	}

	public function next_image_order($machineId)
	{
		return (int) $this->db->query("SELECT MAX(sortOrder) AS lastOrder FROM ju_lab_machine_image WHERE machineId = ?", [(int) $machineId])->row()->lastOrder + 1;
	}

	// Removes the image row and its file. $machineId limits it to the images of that machine.
	public function delete_image($imageId, $machineId = null)
	{
		$image = $this->db->query("SELECT * FROM ju_lab_machine_image WHERE id = ?", [(int) $imageId])->row();
		if (!$image || ($machineId !== null && $image->machineId != $machineId)) {
			return;
		}
		$this->db->where('id', $image->id)->delete('ju_lab_machine_image');
		$file = self::IMAGE_DIR . basename($image->image);
		if (is_file($file)) {
			@unlink($file);
		}
	}

	public function delete_machine($id)
	{
		$machine = $this->get_machine($id);
		if (!$machine) {
			return;
		}
		foreach ($machine->images as $image) {
			$this->delete_image($image->id);
		}
		$this->db->where('id', $machine->id)->delete('ju_lab_machine');
	}

	// Section letter of the machine at the given position: A, B, ... Z, AA, AB, ...
	public function section_letter($index)
	{
		$letter = '';
		for ($n = (int) $index; $n >= 0; $n = intdiv($n, 26) - 1) {
			$letter = chr(65 + $n % 26) . $letter;
		}
		return $letter;
	}

	// Initial content, as supplied by the laboratory. The images are in assets/front/lab-image/.
	private function seed()
	{
		$this->db->insert('ju_lab_page', [
			'title' => 'High Pressure and Temperature Laboratory',
			'intro' => '<p>The High Pressure and Temperature (HPT) Laboratory at the Department of Geological Sciences, Jadavpur University, houses experimental and analytical facilities for research in rock deformation, rheology and geodynamics. Our flagship facility is an indigenously designed and fabricated solid-medium high-pressure–temperature deformation apparatus, with design capacities of 1 GPa confining pressure, 1300°C temperature and 1 GPa differential stress. A distinctive feature of this apparatus is its ability to accommodate relatively large cylindrical rock specimens (30 mm in diameter), facilitating investigations of deformation processes across multiple spatial scales. The laboratory is also equipped with uniaxial and triaxial compression apparatus, a customized motorized shear apparatus for analogue tectonic modelling, and a high-precision laser profilometer for three-dimensional surface profiling. Together, these facilities enable us to explore a wide spectrum of geological processes, ranging from rock fracturing and strain localization to large-scale tectonic deformation. Details of the individual experimental and analytical facilities, along with their technical specifications, are presented below.</p>',
		]);

		$machines = [
			[
				'title' => 'High-Pressure–Temperature Deformation Apparatus',
				'content' => '<p>Designed at Jadavpur University and fabricated in India, this hydraulically operated solid-medium apparatus enables deformation of cylindrical geological specimens under combined pressure and temperature. Separate coaxial loading systems generate confinement and axial deformation.</p>'
					. '<ul>'
					. '<li><strong>Nominal design capacities:</strong> 1 GPa confining pressure, 1300 °C temperature and 1 GPa differential stress.</li>'
					. '<li><strong>Specimen dimensions:</strong> 30 mm diameter; 55 mm length used in experiments.</li>'
					. '<li><strong>Pressure and heating assembly:</strong> 50 mm cell with sodium chloride pressure medium, graphite heater and tungsten-carbide components.</li>'
					. '</ul>'
					. '<h3>HPT apparatus: hydraulic and pressure-vessel systems</h3>'
					. '<p>The hydraulic power pack supplies independent circuits for confinement, clamping and specimen loading. Temperature is controlled through a dedicated electrical heating system.</p>',
				'images' => [
					['hpt-facility.jpg', 'HPT facility: loading frame, pressure vessel, control panel and hydraulic power pack (left); general-arrangement drawing (right).'],
					['hpt-hydraulic-system.jpg', 'Hydraulic power pack, valve and manifold assembly, and hydraulic circuit.'],
					['hpt-pressure-vessel.jpg', 'Installed pressure vessel, coaxial loading paths and axial-section drawing.'],
				],
			],
			[
				'title' => 'Uniaxial Compression Apparatus',
				'content' => '<p>The hydraulically operated Aimil Ltd. compression system is used to investigate material strength and deformation under uniaxial loading. A custom steel jig enables approximately plane-strain compression.</p>'
					. '<ul>'
					. '<li><strong>Maximum load:</strong> 2000 kN.</li>'
					. '<li><strong>Piston travel:</strong> Approximately 50 mm.</li>'
					. '<li><strong>Deformation jig:</strong> 12 × 12 × 9.6 cm; load monitored independently by a load cell.</li>'
					. '</ul>',
				'images' => [
					['uniaxial-compression-press.jpg', 'Compression press'],
					['uniaxial-hydraulic-power-pack.jpg', 'Hydraulic power pack'],
					['uniaxial-plane-strain-jig.jpg', 'Plane-strain deformation jig'],
				],
			],
			[
				'title' => 'Planar Shear Apparatus',
				'content' => '<p>This purpose-built analogue modelling apparatus uses four independently controlled servo motors to impose compression, extension, simple shear, transpression and transtension. An overhead camera records progressive deformation.</p>'
					. '<ul>'
					. '<li><strong>Working table:</strong> 91 × 41 cm.</li>'
					. '<li><strong>Maximum stroke:</strong> 700 mm in shear; 250 mm in compression/extension.</li>'
					. '<li><strong>Motor velocity:</strong> 0.1–40 mm min⁻¹, controlled by a programmable logic controller.</li>'
					. '</ul>',
				'images' => [
					['planar-shear-table.jpg', 'Motorized shear table and overhead camera.'],
				],
			],
			[
				'title' => 'Triaxial Compression Apparatus',
				'content' => '<p>The Aimil motorized triaxial system permits axial deformation at controlled displacement rates under independently regulated hydraulic confinement. A digital data-acquisition system records axial load and displacement.</p>'
					. '<ul>'
					. '<li><strong>Axial load capacity:</strong> 50 kN (AIM-064 loading frame).</li>'
					. '<li><strong>Confining pressure:</strong> Approximately 14.7 MPa (150 kgf cm⁻²; AIM-211 cell).</li>'
					. '<li><strong>Displacement rate:</strong> 30 selectable rates from 0.00048 to 6 mm min⁻¹.</li>'
					. '<li><strong>Confining-pressure system:</strong> AIM-213 pump, rated to 160 bar; AIM-101 data acquisition.</li>'
					. '</ul>',
				'images' => [
					['triaxial-assembly.jpg', 'Triaxial assembly'],
					['triaxial-pressure-cell.jpg', 'Pressure cell and load frame'],
					['triaxial-constant-pressure-system.jpg', 'Constant-pressure system'],
				],
			],
			[
				'title' => 'Laser Profilometer',
				'content' => '<p>A non-contact Micro-Epsilon optoNCDT 1420 laser-displacement sensor (ILD1420-25) mounted on a motorized N. K. Instruments scanning frame reconstructs three-dimensional surface topography for roughness and anisotropy analysis.</p>'
					. '<ul>'
					. '<li><strong>Measurement range:</strong> 25 mm; working distance approximately 25–50 mm.</li>'
					. '<li><strong>Repeatability:</strong> 1 µm.</li>'
					. '<li><strong>Data acquisition:</strong> Approximately 500 readings s⁻¹, with X, Y and Z coordinates.</li>'
					. '</ul>',
				'images' => [
					['laser-scanning-system.jpg', 'Motorized laser scanning system'],
					['laser-sensor-schematic.jpg', 'Laser sensor and scan-frame schematic'],
				],
			],
		];

		foreach ($machines as $position => $machine) {
			$this->db->insert('ju_lab_machine', [
				'title' => $machine['title'],
				'content' => $machine['content'],
				'sortOrder' => $position + 1,
				'publisher' => 1,
				'created' => date('Y-m-d H:i:s'),
			]);
			$machineId = $this->db->insert_id();
			foreach ($machine['images'] as $imagePosition => $image) {
				$this->db->insert('ju_lab_machine_image', [
					'machineId' => $machineId,
					'image' => $image[0],
					'caption' => $image[1],
					'sortOrder' => $imagePosition + 1,
				]);
			}
		}
	}
}
