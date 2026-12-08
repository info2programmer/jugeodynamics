<!DOCTYPE HTML>
<html lang="zxx">

<head>
  <title>Research</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta charset="utf-8">
  <meta name="keywords" content="Skill Point Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
SmartPhone Compatible web template, free WebDesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
  <script>
    addEventListener("load", function() {
      setTimeout(hideURLbar, 0);
    }, false);

    function hideURLbar() {
      window.scrollTo(0, 1);
    }
  </script>

  <!-- Bootstrap Core CSS -->
  <link href="<?php echo base_url() ?>assets/front/css/bootstrap.css" rel='stylesheet' type='text/css' />
  <!-- animation -->
  <link href="<?php echo base_url() ?>assets/front/css/animate.css" rel="stylesheet" type="text/css" media="all">
  <!-- Custom CSS -->
  <link href="<?php echo base_url() ?>assets/front/css/style.css" rel='stylesheet' type='text/css' />
  <!-- courses -->
  <link href="<?php echo base_url() ?>assets/front/css/courses.css" rel="stylesheet" type="text/css" media="all">
  <!-- font-awesome icons -->
  <link href="<?php echo base_url() ?>assets/front/css/fontawesome-all.min.css" rel="stylesheet">
  <!-- //Custom Theme files -->
  <!-- online fonts -->
  <link href="//fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
  <link href="//fonts.googleapis.com/css?family=Gentium+Book+Basic:400,400i,700i" rel="stylesheet">
</head>

<body>
  <div class="se-pre-con"></div>
  <!-- header -->
  <?php $this->load->view('front/layouts/header') ?>
  <!-- //header -->
  <style>
    /* the research photo under a navy tint, so the page title reads on it */
    .research-banner {
      position: relative;
      background-position: center;
    }

    .research-banner:before {
      content: "";
      position: absolute;
      top: 0;
      right: 0;
      bottom: 0;
      left: 0;
      background: linear-gradient(180deg, rgba(58, 61, 102, 0.55) 0%, rgba(43, 45, 79, 0.85) 100%);
    }

    .research-banner .container {
      position: relative;
    }

    .research-page {
      background: #f5f6fa;
    }

    .research-page h3.main-title-agile {
      color: #3a3d66;
    }

    .research-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 26px;
      margin-top: 30px;
    }

    .research-card {
      flex: 0 1 calc((100% - 52px) / 3);
      min-width: 0;
      background: #fff;
      border-top: 3px solid #d9333f;
      border-radius: 8px;
      box-shadow: 0 2px 14px rgba(58, 61, 102, 0.1);
      overflow: hidden;
      transition: box-shadow .25s ease, transform .25s ease;
    }

    .research-card:hover {
      box-shadow: 0 10px 24px rgba(58, 61, 102, 0.2);
      transform: translateY(-3px);
    }

    .research-card-head {
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 24px 26px 20px;
    }

    .research-card-number {
      flex: 0 0 auto;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 46px;
      height: 46px;
      border-radius: 6px;
      background: #3a3d66;
      color: #fff;
      font-size: 17px;
      font-weight: 700;
      line-height: 1;
    }

    .research-card-title {
      margin: 0;
      font-size: 19px;
      font-weight: 600;
      line-height: 1.35;
      color: #3a3d66;
    }

    /* the topics of an area, one per line */
    .research-card-body {
      padding: 0 26px 22px;
      font-size: 15px;
      line-height: 1.6;
      color: #4a4c63;
      overflow-wrap: break-word;
    }

    .research-card-body p {
      margin: 0;
      padding: 11px 0;
      border-top: 1px solid #e3e4ee;
      font-size: 15px;
      line-height: 1.6;
      color: #4a4c63;
    }

    .research-card-body img {
      max-width: 100%;
      height: auto;
    }

    .research-empty {
      margin-top: 30px;
      padding: 30px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(58, 61, 102, 0.1);
      font-size: 15px;
      text-align: center;
      color: #5a5c75;
    }

    @media (max-width: 991px) {
      .research-card {
        flex-basis: calc((100% - 26px) / 2);
      }
    }

    @media (max-width: 767px) {
      .research-grid {
        gap: 18px;
      }

      .research-card {
        flex-basis: 100%;
      }

      .research-card-head {
        padding: 20px 20px 16px;
      }

      .research-card-body {
        padding: 0 20px 16px;
      }
    }
  </style>
  <!-- inner banner -->
  <div class="inner-banner-w3ls research research-banner text-right d-flex align-items-center">
    <div class="container">
      <h6 class="agileinfo-title">Research</h6>
      <ol class="breadcrumb-parent d-flex justify-content-end">
        <li class="breadcrumb-nav">
          <a href="<?php echo base_url() ?>">Home</a>
        </li>
        <li class="breadcrumb-nav active text-capitalize" aria-current="page">Research</li>
      </ol>
    </div>
  </div>
  <!-- //inner banner -->

  <section class="research-page py-5">
    <div class="container py-lg-4">
      <div class="title-section pb-4">
        <h3 class="main-title-agile">Broad Research Area</h3>
        <div class="title-line">
        </div>
      </div>

      <?php if (count($researchList) > 0) : ?>
        <div class="research-grid">
          <?php foreach ($researchList as $position => $list) : ?>
            <article class="research-card">
              <div class="research-card-head">
                <span class="research-card-number"><?php echo sprintf('%02d', $position + 1) ?></span>
                <h4 class="research-card-title"><?php echo $list->title ?></h4>
              </div>
              <div class="research-card-body">
                <?php echo $list->content ?>
              </div>
            </article>
          <?php endforeach ?>
        </div>
      <?php else : ?>
        <p class="research-empty">No research areas to show right now.</p>
      <?php endif ?>
    </div>
  </section>
  <!-- footer top -->
  <?php $this->load->view('front/layouts/footer');
  ?>