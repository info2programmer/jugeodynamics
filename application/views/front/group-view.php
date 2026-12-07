<?php $this->load->view('front/layouts/head') ?>

<body>
    <div class="se-pre-con"></div>
    <!-- header -->
    <?php $this->load->view('front/layouts/header') ?>
    <!-- //header -->
    <!-- banner -->
    <style>
        .group-banner {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(ellipse 45% 70% at 22% 110%, rgba(217, 51, 63, 0.35), rgba(217, 51, 63, 0) 70%),
                linear-gradient(180deg, #3a3d66 0%, #2b2d4f 100%);
        }

        .group-banner .container {
            position: relative;
            z-index: 1;
        }

        .group-banner-plume {
            position: absolute;
            left: 10%;
            bottom: 0;
            height: 96%;
            width: auto;
            pointer-events: none;
        }

        @media screen and (max-width: 768px) {
            .group-banner-plume {
                left: -4%;
                opacity: 0.6;
            }
        }

        .member-card {
            display: flex;
            flex-direction: column;
            width: 100%;
            background: #fff;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(58, 61, 102, 0.12);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .member-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(58, 61, 102, 0.22);
        }

        .member-card-photo {
            display: block;
            aspect-ratio: 4 / 5;
            background: #e9eaf2;
            overflow: hidden;
        }

        .member-card-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
        }

        .member-card-body {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            padding: 18px 20px 20px;
            border-top: 3px solid #d9333f;
        }

        .member-card-name {
            margin: 0 0 8px;
            font-size: 20px;
            font-weight: 700;
            color: #3a3d66;
            text-transform: capitalize;
        }

        .member-card-now {
            margin: 0 0 10px;
            font-size: 14px;
            font-weight: 600;
            color: #3a3d66;
            overflow-wrap: anywhere;
        }

        .member-card-now span {
            display: inline-block;
            margin-right: 6px;
            padding: 1px 8px;
            border-radius: 3px;
            background: #d9333f;
            color: #fff;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .member-card-detail {
            margin: 0 0 10px;
            font-weight: 600;
            color: #3a3d66;
        }

        .team-agile-row + .member-section-title {
            margin-top: 3em;
        }

        .member-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px 4px;
            border-bottom: 1px solid #e3e4ee;
        }

        .member-row-text {
            min-width: 0;
        }

        .member-row .member-card-name {
            margin: 0;
            font-size: 18px;
        }

        .member-row .member-card-now {
            margin: 6px 0 0;
            font-weight: 400;
        }

        .member-row .member-card-actions {
            flex: 0 0 auto;
            margin-top: 0;
        }

        @media screen and (max-width: 576px) {
            .member-row {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        .member-card-about {
            margin: 0 0 16px;
            font-size: 14px;
            line-height: 1.6;
            color: #555;
            overflow-wrap: anywhere;
        }

        .member-card-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: auto;
        }

        .member-card-more {
            margin-right: auto;
            padding: 7px 16px;
            border-radius: 4px;
            background: #3a3d66;
            color: #fff;
            font-size: 14px;
        }

        .member-card-more:hover,
        .member-card-more:focus {
            background: #d9333f;
            color: #fff;
            text-decoration: none;
        }

        .member-card-link {
            width: 35px;
            height: 35px;
            line-height: 35px;
            border-radius: 50%;
            background: #eceef5;
            color: #3a3d66;
            text-align: center;
        }

        .member-card-link:hover,
        .member-card-link:focus {
            background: #d9333f;
            color: #fff;
        }
    </style>
    <div class="inner-banner-w3ls group-banner text-right d-flex align-items-center">
        <!-- mantle plume, echoing the "I" of the logo -->
        <svg class="group-banner-plume" viewBox="0 0 300 345" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
            <defs>
                <linearGradient id="groupPlumeFill" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#e2404b" stop-opacity="0.75" />
                    <stop offset="0.55" stop-color="#d9333f" stop-opacity="0.5" />
                    <stop offset="1" stop-color="#d9333f" stop-opacity="0.15" />
                </linearGradient>
            </defs>
            <path fill="url(#groupPlumeFill)" d="M150 40 C88 40 46 84 46 132 C46 166 74 184 96 172 C113 163 110 138 94 136 C117 128 136 152 139 190 C141 250 134 302 116 345 L184 345 C166 302 159 250 161 190 C164 152 183 128 206 136 C190 138 187 163 204 172 C226 184 254 166 254 132 C254 84 212 40 150 40 Z" />
            <path fill="none" stroke="#ffffff" stroke-opacity="0.12" stroke-width="2" d="M150 18 C74 18 24 72 24 132 C24 176 56 204 92 198" />
            <path fill="none" stroke="#ffffff" stroke-opacity="0.12" stroke-width="2" d="M150 18 C226 18 276 72 276 132 C276 176 244 204 208 198" />
        </svg>
        <div class="container">
            <h6 class="agileinfo-title">Group </h6>
            <ol class="breadcrumb-parent d-flex justify-content-end">
                <li class="breadcrumb-nav">
                    <a href="<?php echo base_url() ?>">Home</a>
                </li>
                <li class="breadcrumb-nav active  text-capitalize" aria-current="page">Members</li>
            </ol>
        </div>
    </div>
    <!-- //banner -->
    <!-- team  -->
    <section class="py-sm-5 py-3 team-agile">
        <div class="container py-md-5">
            <?php // Pages made of titled sections use the section titles as their headings ?>
            <?php if (!isset($groupSections)) : ?>
                <div class="title-section pb-4">
                    <h3 class="main-title-agile"><?php echo isset($pageHeading) ? html_escape($pageHeading) : 'meet our team' ?></h3>
                    <div class="title-line">
                    </div>
                </div>
            <?php endif ?>
            <?php
            // A page is one or more sections of members; a single member type is one untitled section
            if (!isset($groupSections)) {
                $groupSections = [['title' => null, 'members' => $groupList]];
            }
            ?>
            <?php foreach ($groupSections as $section) : ?>
            <?php $groupList = $section['members']; ?>
            <?php if (!empty($section['title'])) : ?>
                <div class="title-section member-section-title pb-4">
                    <h3 class="main-title-agile"><?php echo html_escape($section['title']) ?></h3>
                    <div class="title-line">
                    </div>
                </div>
            <?php endif ?>
            <div class="d-flex team-agile-row <?php echo !empty($section['title']) ? 'pt-2' : 'pt-sm-5 pt-3' ?>">
                <?php if (count($groupList)) : ?>
                    <?php foreach ($groupList as $list) : ?>
                        <?php
                        // "about" is rich-text HTML: reduce it to plain text before cutting, so a cut can never leave a broken tag behind
                        $aboutText = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($list->about), ENT_QUOTES, 'UTF-8')));
                        $aboutExcerpt = mb_strlen($aboutText) > 150 ? rtrim(mb_substr($aboutText, 0, 150)) . '…' : $aboutText;
                        ?>
                        <?php if (!empty($isPastGroup)) : ?>
                            <div class="col-12">
                                <div class="member-row">
                                    <div class="member-row-text">
                                        <h3 class="member-card-name"><?php echo html_escape($list->name) ?></h3>
                                        <?php if (!empty($list->currentPosition)) : ?>
                                            <p class="member-card-now"><span>Now</span> <?php echo html_escape($list->currentPosition) ?></p>
                                        <?php endif ?>
                                    </div>
                                    <div class="member-card-actions">
                                        <a class="member-card-more" href="javascript:void(0)" onclick="getMemberDetails(<?php echo (int) $list->id ?>)" data-toggle="modal" data-target="#exampleModal">Read More</a>
                                        <?php if ($list->link1) : ?>
                                            <a class="member-card-link" href="<?php echo html_escape($list->link1) ?>" target="_blank" rel="noopener" aria-label="Profile link">
                                                <i class="fa fa-plus"></i>
                                            </a>
                                        <?php endif ?>
                                        <?php if ($list->link2) : ?>
                                            <a class="member-card-link" href="<?php echo html_escape($list->link2) ?>" target="_blank" rel="noopener" aria-label="Website link">
                                                <i class="fa fa-link"></i>
                                            </a>
                                        <?php endif ?>
                                    </div>
                                </div>
                            </div>
                            <?php continue; ?>
                        <?php endif ?>
                        <div class="col-lg-4 col-md-6 mb-4 d-flex">
                            <div class="member-card">
                                <a class="member-card-photo" href="javascript:void(0)" onclick="getMemberDetails(<?php echo (int) $list->id ?>)" data-toggle="modal" data-target="#exampleModal">
                                    <img src="<?php echo base_url() ?>assets/front/group-image/<?php echo html_escape($list->image) ?>" alt="<?php echo html_escape($list->name) ?>" />
                                </a>
                                <div class="member-card-body">
                                    <h3 class="member-card-name"><?php echo html_escape($list->name) ?></h3>
                                    <?php if (!empty($list->currentPosition)) : ?>
                                        <p class="member-card-now"><span>Now</span> <?php echo html_escape($list->currentPosition) ?></p>
                                    <?php endif ?>
                                    <?php if ($aboutExcerpt !== '') : ?>
                                        <p class="member-card-about"><?php echo html_escape($aboutExcerpt) ?></p>
                                    <?php endif ?>
                                    <div class="member-card-actions">
                                        <a class="member-card-more" href="javascript:void(0)" onclick="getMemberDetails(<?php echo (int) $list->id ?>)" data-toggle="modal" data-target="#exampleModal">Read More</a>
                                        <?php if ($list->link1) : ?>
                                            <a class="member-card-link" href="<?php echo html_escape($list->link1) ?>" target="_blank" rel="noopener" aria-label="Profile link">
                                                <i class="fa fa-plus"></i>
                                            </a>
                                        <?php endif ?>
                                        <?php if ($list->link2) : ?>
                                            <a class="member-card-link" href="<?php echo html_escape($list->link2) ?>" target="_blank" rel="noopener" aria-label="Website link">
                                                <i class="fa fa-link"></i>
                                            </a>
                                        <?php endif ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                <?php else : ?>
                    <div class="col-md-12">
                        <h3>No Members Found</h3>
                    </div>
                <?php endif ?>
            </div>
            <?php endforeach ?>
            <?php if (!empty($paginationLinks)) : ?>
                <nav class="mt-4" aria-label="Member pages">
                    <?php echo $paginationLinks ?>
                </nav>
            <?php endif ?>
        </div>
    </section>
    <section>
        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="se-pre-con" id="spiner"></div>
                        <div id="modalContent"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php $this->load->view('front/layouts/footer');
    ?>
    <script>
        getMemberDetails = (id) => {
            $('#spiner').attr('style', 'display : block');
            $.ajax({
                type: "post",
                url: "<?php echo base_url() ?>welcome/memberDetails",
                data: {
                    'memberId': id
                },
                dataType: "json",
                beforeSend: function(response) {
                    $('#spiner').attr('style', 'display : block');
                }
            }).done(rply => {
                console.log(rply)
                $('#spiner').attr('style', 'display : none');
                $('#modalContent').html(rply.memberDetails.about);
                if (rply.memberDetails.currentPosition) {
                    $('<p class="member-card-now"><span>Now</span> </p>')
                        .append(document.createTextNode(rply.memberDetails.currentPosition))
                        .prependTo('#modalContent');
                }
                // The part of the Name field that is not the person's name (university, tenure, role)
                if (rply.memberDetails.nameDetail) {
                    $('<p class="member-card-detail"></p>')
                        .text(rply.memberDetails.nameDetail)
                        .prependTo('#modalContent');
                }
                $('#exampleModalLabel').text(rply.memberDetails.name);
            });
        }
    </script>