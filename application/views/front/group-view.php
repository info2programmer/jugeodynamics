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
            <div class="title-section pb-4">
                <h3 class="main-title-agile">meet our team</h3>
                <div class="title-line">
                </div>
            </div>
            <div class="d-flex team-agile-row pt-sm-5 pt-3">
                <?php if (count($groupList)) : ?>
                    <?php foreach ($groupList as $list) : ?>
                        <div class="col-lg-4 col-md-6 mt-md-0 mt-4 mb-4">
                            <div class="box20">
                                <img src="<?php echo base_url() ?>assets/front/group-image/<?php echo $list->image ?>" alt="<?php echo $list->name ?>" class="img-fluid" />
                                <div class="box-content">
                                    <h3 class="title"><?php echo $list->name ?></h3>
                                    <span class="post"><?php echo substr($list->about, 0, 150) . ".....<a class='badge badge-secondary' href='javascript:void(0)' onclick='getMemberDetails($list->id)' data-toggle='modal' data-target='#exampleModal'>Read More</a>" ?></span>
                                </div>
                                <ul class="icon">
                                    <li>
                                        <a onclick="getMemberDetails(<?php echo $list->id ?>)" data-toggle="modal" data-target="#exampleModal">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                    </li>
                                    <?php if ($list->link1) : ?>
                                        <li>
                                            <a href="<?php echo $list->link1 ?>">
                                                <i class="fa fa-plus"></i>
                                            </a>
                                        </li>
                                    <?php endif ?>
                                    <?php if ($list->link2) : ?>
                                        <li>
                                            <a href="<?php echo $list->link2 ?>">
                                                <i class="fa fa-link"></i>
                                            </a>
                                        </li>
                                    <?php endif ?>
                                </ul>
                            </div>
                        </div>
                    <?php endforeach ?>
                <?php else : ?>
                    <div class="col-md-12">
                        <h3>No Members Found</h3>
                    </div>
                <?php endif ?>
            </div>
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
                $('#exampleModalLabel').html(rply.memberDetails.name);
            });
        }
    </script>