<?php $this->load->view('front/layouts/head') ?>

<body>
    <div class="se-pre-con"></div>
    <!-- header -->
    <?php $this->load->view('front/layouts/header') ?>
    <!-- //header -->
    <style>
        .lab-banner {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(ellipse 45% 70% at 22% 110%, rgba(217, 51, 63, 0.35), rgba(217, 51, 63, 0) 70%),
                linear-gradient(180deg, #3a3d66 0%, #2b2d4f 100%);
        }

        .lab-page {
            background: #f5f6fa;
        }

        .lab-page h3.main-title-agile {
            color: #3a3d66;
        }

        .lab-intro {
            margin-top: 10px;
            padding: 26px 30px;
            background: #fff;
            border-left: 4px solid #d9333f;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(58, 61, 102, 0.1);
            font-size: 16px;
            line-height: 1.85;
            color: #4a4c63;
        }

        .lab-intro p:last-child {
            margin-bottom: 0;
        }

        /* jump links to the machines */
        .lab-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 28px 0 0;
            padding: 0;
            list-style: none;
        }

        .lab-nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 7px 16px 7px 7px;
            background: #fff;
            border: 1px solid #dfe0ec;
            border-radius: 40px;
            font-size: 14px;
            font-weight: 500;
            color: #3a3d66;
            text-decoration: none;
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .lab-nav a:hover {
            border-color: #d9333f;
            box-shadow: 0 4px 12px rgba(58, 61, 102, 0.16);
            transform: translateY(-1px);
        }

        .lab-nav span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 26px;
            height: 26px;
            padding: 0 6px;
            border-radius: 13px;
            background: #3a3d66;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
        }

        .lab-machine {
            margin-top: 36px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 14px rgba(58, 61, 102, 0.1);
            overflow: hidden;
            scroll-margin-top: 20px;
        }

        .lab-machine-head {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px 30px;
            border-bottom: 3px solid #d9333f;
            background: linear-gradient(180deg, #3a3d66 0%, #2f3157 100%);
        }

        .lab-machine-letter {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            height: 44px;
            padding: 0 8px;
            border-radius: 6px;
            background: #d9333f;
            color: #fff;
            font-size: 22px;
            font-weight: 700;
            line-height: 1;
        }

        .lab-machine-title {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
            line-height: 1.3;
            color: #fff;
        }

        .lab-machine-body {
            padding: 28px 30px 30px;
        }

        .lab-machine-content {
            font-size: 15px;
            line-height: 1.8;
            color: #4a4c63;
        }

        .lab-machine-content p {
            margin-bottom: 16px;
        }

        .lab-machine-content > :last-child {
            margin-bottom: 0;
        }

        /* specification list */
        .lab-machine-content ul {
            margin: 0 0 20px;
            padding: 0;
            list-style: none;
            border: 1px solid #e3e4ee;
            border-radius: 6px;
            overflow: hidden;
        }

        .lab-machine-content ul li {
            padding: 11px 16px 11px 34px;
            position: relative;
            border-bottom: 1px solid #e3e4ee;
        }

        .lab-machine-content ul li:last-child {
            border-bottom: 0;
        }

        .lab-machine-content ul li:nth-child(odd) {
            background: #f8f8fc;
        }

        .lab-machine-content ul li:before {
            content: "";
            position: absolute;
            left: 16px;
            top: 21px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #d9333f;
        }

        .lab-machine-content ol {
            margin: 0 0 20px 22px;
        }

        .lab-machine-content strong {
            color: #3a3d66;
        }

        .lab-machine-content h1,
        .lab-machine-content h2,
        .lab-machine-content h3 {
            margin: 26px 0 12px;
            padding-left: 12px;
            border-left: 3px solid #d9333f;
            font-size: 17px;
            font-weight: 600;
            line-height: 1.4;
            color: #3a3d66;
        }

        .lab-machine-content img {
            max-width: 100%;
            height: auto;
        }

        .lab-figures {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 26px;
        }

        .lab-figures-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        /* a machine with one photo shows it beside the text */
        .lab-machine-split {
            display: grid;
            grid-template-columns: minmax(0, 3fr) minmax(0, 2fr);
            gap: 30px;
            align-items: start;
        }

        .lab-machine-split .lab-figures {
            grid-template-columns: 1fr;
            margin-top: 0;
        }

        .lab-figure {
            display: flex;
            flex-direction: column;
            margin: 0;
            border: 1px solid #e3e4ee;
            border-radius: 6px;
            overflow: hidden;
            background: #fff;
            transition: box-shadow .25s ease, transform .25s ease;
        }

        .lab-figure:hover {
            box-shadow: 0 10px 24px rgba(58, 61, 102, 0.2);
            transform: translateY(-3px);
        }

        .lab-figure a {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 300px;
            padding: 12px;
            background: #f1f2f8;
            cursor: zoom-in;
        }

        .lab-machine-split .lab-figure a {
            height: 380px;
        }

        .lab-figure img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .lab-figure figcaption {
            flex: 1 1 auto;
            padding: 12px 14px;
            border-top: 1px solid #e3e4ee;
            font-size: 13px;
            line-height: 1.5;
            color: #5a5c75;
            text-align: center;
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
            background: rgba(27, 28, 51, 0.93);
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
            border-radius: 4px;
            background: #fff;
        }

        .lab-lightbox p {
            margin: 14px 0 0;
            color: #fff;
            font-size: 14px;
            text-align: center;
        }

        @media (max-width: 991px) {
            .lab-figures {
                grid-template-columns: repeat(2, 1fr);
            }

            .lab-machine-split {
                grid-template-columns: 1fr;
            }
        }

        /* phones: one photo per row at the full card width, the frame as tall as the photo */
        @media (max-width: 767px) {
            .lab-figures,
            .lab-figures-2 {
                grid-template-columns: 1fr;
            }

            .lab-figure a,
            .lab-machine-split .lab-figure a {
                height: auto;
                padding: 10px;
            }

            .lab-figure img {
                max-height: 70vh;
            }

            .lab-figure figcaption {
                font-size: 14px;
            }
        }

        @media (max-width: 575px) {
            .lab-intro {
                padding: 20px;
                font-size: 15px;
            }

            .lab-machine-head {
                padding: 16px 18px;
                gap: 12px;
            }

            .lab-machine-letter {
                min-width: 36px;
                height: 36px;
                font-size: 18px;
            }

            .lab-machine-title {
                font-size: 18px;
            }

            .lab-machine-body {
                padding: 20px 18px;
            }

        }
    </style>
    <!-- inner banner -->
    <div class="inner-banner-w3ls lab-banner text-right d-flex align-items-center">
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
    <section class="lab-page py-5">
        <div class="container py-lg-4">
            <div class="title-section pb-4">
                <h3 class="main-title-agile"><?php echo html_escape($labPage->title) ?></h3>
                <div class="title-line"></div>
            </div>

            <?php if (trim((string) $labPage->intro) !== '') : ?>
                <div class="lab-intro"><?php echo $labPage->intro ?></div>
            <?php endif ?>

            <?php if (count($machineList) > 1) : ?>
                <ul class="lab-nav">
                    <?php foreach ($machineList as $position => $machine) : ?>
                        <li><a href="#machine-<?php echo (int) $machine->id ?>"><span><?php echo $this->lab_model->section_letter($position) ?></span><?php echo html_escape($machine->title) ?></a></li>
                    <?php endforeach ?>
                </ul>
            <?php endif ?>

            <?php foreach ($machineList as $position => $machine) : ?>
                <?php $imageCount = count($machine->images) ?>
                <article class="lab-machine" id="machine-<?php echo (int) $machine->id ?>">
                    <div class="lab-machine-head">
                        <span class="lab-machine-letter"><?php echo $this->lab_model->section_letter($position) ?></span>
                        <h3 class="lab-machine-title"><?php echo html_escape($machine->title) ?></h3>
                    </div>
                    <div class="lab-machine-body<?php if ($imageCount == 1) : ?> lab-machine-split<?php endif ?>">
                        <div class="lab-machine-content"><?php echo $machine->content ?></div>
                        <?php if ($imageCount > 0) : ?>
                            <div class="lab-figures<?php if ($imageCount == 2 || $imageCount == 4) : ?> lab-figures-2<?php endif ?>">
                                <?php foreach ($machine->images as $image) : ?>
                                    <?php $src = base_url() . Lab_model::IMAGE_DIR . html_escape($image->image) ?>
                                    <figure class="lab-figure">
                                        <a href="<?php echo $src ?>" class="lab-zoom" data-caption="<?php echo html_escape($image->caption) ?>">
                                            <img src="<?php echo $src ?>" alt="<?php echo html_escape(trim((string) $image->caption) !== '' ? $image->caption : $machine->title) ?>" loading="lazy">
                                        </a>
                                        <?php if (trim((string) $image->caption) !== '') : ?>
                                            <figcaption><?php echo html_escape($image->caption) ?></figcaption>
                                        <?php endif ?>
                                    </figure>
                                <?php endforeach ?>
                            </div>
                        <?php endif ?>
                    </div>
                </article>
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
