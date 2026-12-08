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

        .team-agile-row + .member-section-title,
        .member-list + .member-section-title {
            margin-top: 3em;
        }

        /* past members: a plain list, one row per person, without photos */
        .group-past {
            background: #f5f6fa;
        }

        .group-past h3.main-title-agile {
            color: #3a3d66;
        }

        .member-list {
            margin: 30px 0 0;
            padding: 0;
            list-style: none;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 14px rgba(58, 61, 102, 0.1);
            overflow: hidden;
        }

        .member-row {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 18px 26px 18px 23px;
            border-left: 3px solid transparent;
            transition: background .2s ease, border-color .2s ease;
        }

        .member-row + .member-row {
            border-top: 1px solid #e3e4ee;
        }

        .member-row:hover {
            border-left-color: #d9333f;
            background: #fafbfd;
        }

        /* the person's initials stand in for a photo */
        .member-row-initials {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #3a3d66;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .member-row-text {
            flex: 1 1 auto;
            min-width: 0;
        }

        .member-row .member-card-name {
            margin: 0;
            font-size: 17px;
            font-weight: 600;
            line-height: 1.4;
        }

        .member-row .member-card-now {
            margin: 4px 0 0;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.6;
            color: #4a4c63;
        }

        .member-row .member-card-actions {
            flex: 0 0 auto;
            margin-top: 0;
        }

        .member-row .member-card-more {
            margin-right: 0;
            padding: 6px 16px;
            border: 1px solid #3a3d66;
            background: transparent;
            color: #3a3d66;
            font-size: 13px;
            font-weight: 500;
        }

        .member-row .member-card-more:hover,
        .member-row .member-card-more:focus {
            border-color: #d9333f;
            background: #d9333f;
            color: #fff;
        }

        .member-list-empty {
            margin: 0;
            padding: 30px;
            font-size: 15px;
            text-align: center;
            color: #5a5c75;
        }

        .group-pagination {
            margin-top: 40px;
        }

        .group-pagination .pagination {
            gap: 6px;
        }

        .group-pagination .page-link {
            min-width: 40px;
            padding: 8px 12px;
            border: 1px solid #dfe0ec;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
            color: #3a3d66;
        }

        .group-pagination a.page-link:hover {
            border-color: #d9333f;
            background: #fff;
            color: #d9333f;
        }

        .group-pagination .page-item.active .page-link {
            border-color: #3a3d66;
            background: #3a3d66;
            color: #fff;
        }

        @media screen and (max-width: 576px) {
            .member-row {
                flex-wrap: wrap;
                gap: 12px 14px;
                padding: 16px 16px 16px 13px;
            }

            .member-row-initials {
                width: 42px;
                height: 42px;
                font-size: 14px;
            }

            .member-row-text {
                flex-basis: calc(100% - 56px);
            }

            .member-row .member-card-actions {
                margin-left: 56px;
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

        /* member details dialog (Read More) */
        .modal-backdrop {
            background: #1b1c33;
        }

        .modal-backdrop.show {
            opacity: 0.75;
        }

        .member-modal .modal-dialog {
            max-width: 640px;
        }

        .member-modal .modal-content {
            border: 0;
            border-radius: 10px;
            box-shadow: 0 20px 50px rgba(20, 21, 40, 0.45);
            overflow: hidden;
        }

        .member-modal .modal-header {
            align-items: center;
            gap: 16px;
            padding: 22px 26px;
            border-bottom: 3px solid #d9333f;
            border-radius: 0;
            background: linear-gradient(180deg, #3a3d66 0%, #2f3157 100%);
        }

        /* the member's photo, or their initials where the page shows no photos */
        .member-modal-avatar {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            border: 2px solid rgba(255, 255, 255, 0.35);
            border-radius: 50%;
            background: #d9333f;
            color: #fff;
            font-size: 21px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            overflow: hidden;
        }

        .member-modal-avatar:empty {
            display: none;
        }

        .member-modal-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
        }

        .member-modal-heading {
            flex: 1 1 auto;
            min-width: 0;
        }

        .member-modal .modal-title {
            font-size: 21px;
            font-weight: 600;
            line-height: 1.3;
            color: #fff;
            overflow-wrap: anywhere;
        }

        .member-modal-detail {
            margin: 3px 0 0;
            font-size: 14px;
            line-height: 1.5;
            color: #c3c5dd;
            overflow-wrap: anywhere;
        }

        .member-modal-detail:empty {
            display: none;
        }

        .member-modal .close {
            flex: 0 0 auto;
            align-self: flex-start;
            width: 34px;
            height: 34px;
            margin: -4px -8px 0 0;
            padding: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            font-size: 22px;
            font-weight: 400;
            line-height: 34px;
            text-shadow: none;
            opacity: 1;
            transition: background .2s ease;
        }

        .member-modal .close:hover,
        .member-modal .close:focus {
            background: #d9333f;
            color: #fff;
            opacity: 1;
            outline: none;
        }

        .member-modal .modal-body {
            padding: 24px 26px;
        }

        .member-modal-now {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin: 0 0 18px;
            padding: 14px 16px;
            border-left: 3px solid #d9333f;
            border-radius: 6px;
            background: #f5f6fa;
            font-size: 15px;
            font-weight: 500;
            line-height: 1.6;
            color: #3a3d66;
            overflow-wrap: anywhere;
        }

        .member-modal-now span {
            flex: 0 0 auto;
            margin-top: 2px;
            padding: 1px 8px;
            border-radius: 3px;
            background: #d9333f;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            line-height: 1.6;
            text-transform: uppercase;
        }

        .member-modal-about {
            font-size: 15px;
            line-height: 1.8;
            color: #4a4c63;
            overflow-wrap: anywhere;
        }

        .member-modal-about p {
            margin: 0 0 12px;
            font-size: 15px;
            line-height: 1.8;
            color: #4a4c63;
        }

        .member-modal-about > :last-child {
            margin-bottom: 0;
        }

        .member-modal-about a {
            color: #d9333f;
        }

        .member-modal-about img {
            max-width: 100%;
            height: auto;
        }

        .member-modal-status {
            margin: 0;
            padding: 16px 0;
            font-size: 15px;
            text-align: center;
            color: #5a5c75;
        }

        .member-modal .modal-footer {
            flex-wrap: wrap;
            gap: 10px;
            padding: 16px 26px;
            border-top: 1px solid #e3e4ee;
            background: #fafbfd;
        }

        .member-modal .modal-footer > * {
            margin: 0;
        }

        .member-modal-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-right: auto !important;
        }

        .member-modal-links a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 6px;
            background: #3a3d66;
            color: #fff;
            font-size: 14px;
            font-weight: 500;
        }

        .member-modal-links a:hover,
        .member-modal-links a:focus {
            background: #d9333f;
            color: #fff;
            text-decoration: none;
        }

        .member-modal-close {
            padding: 8px 22px;
            border: 1px solid #3a3d66;
            border-radius: 6px;
            background: transparent;
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            color: #3a3d66;
            cursor: pointer;
            transition: background .2s ease, color .2s ease;
        }

        .member-modal-close:hover,
        .member-modal-close:focus {
            background: #3a3d66;
            color: #fff;
            outline: none;
        }

        @media screen and (max-width: 576px) {
            .member-modal .modal-header {
                gap: 12px;
                padding: 18px;
            }

            .member-modal-avatar {
                width: 52px;
                height: 52px;
                font-size: 17px;
            }

            .member-modal .modal-title {
                font-size: 18px;
            }

            .member-modal .modal-body {
                padding: 20px 18px;
            }

            .member-modal .modal-footer {
                padding: 14px 18px;
            }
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
    <section class="py-sm-5 py-3 team-agile<?php echo !empty($isPastGroup) ? ' group-past' : '' ?>">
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
            <?php if (!empty($isPastGroup)) : ?>
                <?php if (count($groupList)) : ?>
                    <ul class="member-list">
                        <?php foreach ($groupList as $list) : ?>
                            <?php
                            // Initials of the first and last name, leaving out a leading title such as "Dr." or "Prof."
                            $nameWords = preg_split('/\s+/u', trim(preg_replace('/^((dr|prof|mr|mrs|ms)\.?\s+)+/iu', '', trim($list->name))), -1, PREG_SPLIT_NO_EMPTY);
                            $initials = count($nameWords) ? mb_substr($nameWords[0], 0, 1) . (count($nameWords) > 1 ? mb_substr(end($nameWords), 0, 1) : '') : '';
                            ?>
                            <li class="member-row">
                                <span class="member-row-initials" aria-hidden="true"><?php echo html_escape($initials) ?></span>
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
                            </li>
                        <?php endforeach ?>
                    </ul>
                <?php else : ?>
                    <div class="member-list"><p class="member-list-empty">No members to show right now.</p></div>
                <?php endif ?>
                <?php continue; ?>
            <?php endif ?>
            <div class="d-flex team-agile-row <?php echo !empty($section['title']) ? 'pt-2' : 'pt-sm-5 pt-3' ?>">
                <?php if (count($groupList)) : ?>
                    <?php foreach ($groupList as $list) : ?>
                        <?php
                        // "about" is rich-text HTML: reduce it to plain text before cutting, so a cut can never leave a broken tag behind
                        $aboutText = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($list->about), ENT_QUOTES, 'UTF-8')));
                        $aboutExcerpt = mb_strlen($aboutText) > 150 ? rtrim(mb_substr($aboutText, 0, 150)) . '…' : $aboutText;
                        ?>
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
                <nav class="group-pagination" aria-label="Member pages">
                    <?php echo $paginationLinks ?>
                </nav>
            <?php endif ?>
        </div>
    </section>
    <section>
        <!-- Modal -->
        <div class="modal fade member-modal" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <span class="member-modal-avatar" id="memberModalAvatar" aria-hidden="true"></span>
                        <div class="member-modal-heading">
                            <h5 class="modal-title" id="exampleModalLabel"></h5>
                            <p class="member-modal-detail" id="memberModalDetail"></p>
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div id="modalContent"></div>
                    </div>
                    <div class="modal-footer">
                        <div class="member-modal-links" id="memberModalLinks"></div>
                        <button type="button" class="member-modal-close" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php $this->load->view('front/layouts/footer');
    ?>
    <script>
        // Pages of past members show no photos, so their dialog shows initials instead
        var memberModalShowsPhoto = <?php echo !empty($isPastGroup) ? 'false' : 'true' ?>;

        // Initials of the first and last name, leaving out a leading title such as "Dr." or "Prof."
        memberInitials = (name) => {
            var words = String(name || '').trim().replace(/^((dr|prof|mr|mrs|ms)\.?\s+)+/i, '').split(/\s+/).filter(Boolean);
            if (!words.length) {
                return '';
            }
            return Array.from(words[0])[0] + (words.length > 1 ? Array.from(words[words.length - 1])[0] : '');
        }

        getMemberDetails = (id) => {
            // Empty the dialog first, so the previous member never shows while this one loads
            $('#exampleModalLabel').text('');
            $('#memberModalDetail').text('');
            $('#memberModalAvatar').empty();
            $('#memberModalLinks').empty();
            $('#modalContent').html('<p class="member-modal-status">Loading…</p>');
            $.ajax({
                type: "post",
                url: "<?php echo base_url() ?>welcome/memberDetails",
                data: {
                    'memberId': id
                },
                dataType: "json"
            }).done(rply => {
                var member = rply.memberDetails;
                if (!member) {
                    $('#modalContent').html('<p class="member-modal-status">This member could not be found.</p>');
                    return;
                }
                $('#exampleModalLabel').text(member.name);
                // The part of the Name field that is not the person's name (university, tenure, role)
                $('#memberModalDetail').text(member.nameDetail || '');
                if (memberModalShowsPhoto && member.image) {
                    $('<img alt="">').attr('src', "<?php echo base_url() ?>assets/front/group-image/" + encodeURIComponent(member.image)).appendTo('#memberModalAvatar');
                } else {
                    $('#memberModalAvatar').text(memberInitials(member.name));
                }
                $('#modalContent').empty();
                if (member.currentPosition) {
                    $('<div class="member-modal-now"><span>Now</span></div>')
                        .append($('<div></div>').text(member.currentPosition))
                        .appendTo('#modalContent');
                }
                if ($.trim(member.about || '') !== '') {
                    $('<div class="member-modal-about"></div>').html(member.about).appendTo('#modalContent');
                }
                if (!$('#modalContent').children().length) {
                    $('#modalContent').html('<p class="member-modal-status">No further details have been added yet.</p>');
                }
                if (member.link1) {
                    $('<a target="_blank" rel="noopener"><i class="fa fa-plus" aria-hidden="true"></i>Profile</a>').attr('href', member.link1).appendTo('#memberModalLinks');
                }
                if (member.link2) {
                    $('<a target="_blank" rel="noopener"><i class="fa fa-link" aria-hidden="true"></i>Website</a>').attr('href', member.link2).appendTo('#memberModalLinks');
                }
            }).fail(() => {
                $('#modalContent').html('<p class="member-modal-status">The details could not be loaded. Please try again.</p>');
            });
        }
    </script>