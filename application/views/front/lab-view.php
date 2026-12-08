<?php $this->load->view('front/layouts/head') ?>

<body>
    <div class="se-pre-con"></div>
    <!-- header -->
    <?php $this->load->view('front/layouts/header') ?>
    <!-- //header -->
    <style>
        .lab-intro {
            font-size: 16px;
            line-height: 1.8;
            color: #444;
            text-align: justify;
        }

        .lab-machine {
            margin-top: 50px;
            padding-top: 40px;
            border-top: 1px solid #e5e5e5;
        }

        .lab-machine-title {
            font-size: 24px;
            font-weight: 600;
            color: #222;
            margin-bottom: 18px;
        }

        .lab-machine-content {
            font-size: 15px;
            line-height: 1.8;
            color: #444;
        }

        .lab-machine-content p {
            margin-bottom: 14px;
            text-align: justify;
        }

        .lab-machine-content ul,
        .lab-machine-content ol {
            margin: 0 0 16px 22px;
        }

        .lab-machine-content li {
            margin-bottom: 6px;
        }

        .lab-machine-content h1,
        .lab-machine-content h2,
        .lab-machine-content h3 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin: 24px 0 10px;
        }

        .lab-machine-content img {
            max-width: 100%;
            height: auto;
        }

        .lab-figures {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-end;
            gap: 24px;
            margin-top: 24px;
        }

        .lab-figure {
            flex: 0 1 auto;
            max-width: 100%;
            margin: 0;
            text-align: center;
        }

        .lab-figure a {
            display: inline-block;
            cursor: zoom-in;
        }

        .lab-figure img {
            max-width: 100%;
            max-height: 440px;
            height: auto;
            border: 1px solid #ddd;
            background: #fff;
        }

        .lab-figure figcaption {
            max-width: 620px;
            margin: 8px auto 0;
            font-size: 13px;
            font-style: italic;
            color: #666;
        }

        .lab-lightbox {
            display: none;
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            z-index: 2000;
            padding: 30px;
            background: rgba(0, 0, 0, 0.88);
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: zoom-out;
        }

        .lab-lightbox.open {
            display: flex;
        }

        .lab-lightbox img {
            max-width: 100%;
            max-height: calc(100% - 60px);
            background: #fff;
        }

        .lab-lightbox p {
            margin: 14px 0 0;
            color: #fff;
            font-size: 14px;
            text-align: center;
        }

        @media (max-width: 575px) {
            .lab-machine-title {
                font-size: 20px;
            }

            .lab-figure img {
                max-height: 360px;
            }
        }
    </style>
    <!-- inner banner -->
    <div class="inner-banner-w3ls text-right d-flex align-items-center">
        <div class="container">
            <h6 class="agileinfo-title">Lab </h6>
            <ol class="breadcrumb-parent d-flex justify-content-end">
                <li class="breadcrumb-nav">
                    <a href="<?php echo base_url() ?>">Home</a>
                </li>
                <li class="breadcrumb-nav active  text-capitalize" aria-current="page">Lab</li>
            </ol>
        </div>
    </div>
    <!-- //inner banner -->
    <section class="courses-sec py-5">
        <div class="container py-lg-5">
            <div class="title-section pb-4">
                <h3 class="main-title-agile"><?php echo html_escape($labPage->title) ?></h3>
                <div class="title-line"></div>
            </div>

            <?php if (trim((string) $labPage->intro) !== '') : ?>
                <div class="lab-intro"><?php echo $labPage->intro ?></div>
            <?php endif ?>

            <?php foreach ($machineList as $position => $machine) : ?>
                <div class="lab-machine" id="machine-<?php echo (int) $machine->id ?>">
                    <h3 class="lab-machine-title"><?php echo $this->lab_model->section_letter($position) ?>. <?php echo html_escape($machine->title) ?></h3>
                    <div class="lab-machine-content"><?php echo $machine->content ?></div>
                    <?php if (count($machine->images) > 0) : ?>
                        <div class="lab-figures">
                            <?php foreach ($machine->images as $image) : ?>
                                <?php $src = base_url() . Lab_model::IMAGE_DIR . html_escape($image->image) ?>
                                <figure class="lab-figure">
                                    <a href="<?php echo $src ?>" class="lab-zoom" data-caption="<?php echo html_escape($image->caption) ?>">
                                        <img src="<?php echo $src ?>" alt="<?php echo html_escape($image->caption !== '' && $image->caption !== null ? $image->caption : $machine->title) ?>" loading="lazy">
                                    </a>
                                    <?php if (trim((string) $image->caption) !== '') : ?>
                                        <figcaption><?php echo html_escape($image->caption) ?></figcaption>
                                    <?php endif ?>
                                </figure>
                            <?php endforeach ?>
                        </div>
                    <?php endif ?>
                </div>
            <?php endforeach ?>
        </div>
    </section>

    <div class="lab-lightbox" id="labLightbox" role="dialog" aria-modal="true" aria-label="Enlarged image">
        <img src="" alt="">
        <p></p>
    </div>
    <script>
        (function() {
            var box = document.getElementById('labLightbox');
            var close = function() {
                box.classList.remove('open');
            };
            document.querySelectorAll('.lab-zoom').forEach(function(link) {
                link.addEventListener('click', function(event) {
                    event.preventDefault();
                    box.querySelector('img').src = link.href;
                    box.querySelector('img').alt = link.getAttribute('data-caption');
                    box.querySelector('p').textContent = link.getAttribute('data-caption');
                    box.classList.add('open');
                });
            });
            box.addEventListener('click', close);
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    close();
                }
            });
        })();
    </script>
    <?php $this->load->view('front/layouts/footer'); ?>
