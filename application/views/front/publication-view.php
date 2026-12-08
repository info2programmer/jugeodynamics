<!DOCTYPE HTML>
<html lang="zxx">

<head>
  <title>Publications</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta charset="utf-8">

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
    /* the publications photo under a navy tint, so the page title reads on it */
    .pub-banner {
      position: relative;
      background: url(<?php echo base_url() ?>assets/front/images/publication.jpg) no-repeat center center;
      background-size: cover;
    }

    .pub-banner:before {
      content: "";
      position: absolute;
      top: 0;
      right: 0;
      bottom: 0;
      left: 0;
      background: linear-gradient(180deg, rgba(58, 61, 102, 0.55) 0%, rgba(43, 45, 79, 0.85) 100%);
    }

    .pub-banner .container {
      position: relative;
    }

    .pub-page {
      background: #f5f6fa;
    }

    /* one block per year: the year on the left, its publications on the right */
    .pub-year {
      display: grid;
      grid-template-columns: 130px minmax(0, 1fr);
      gap: 30px;
      padding: 34px 0;
      border-top: 1px solid #dfe0ec;
    }

    .pub-year:first-child {
      padding-top: 0;
      border-top: 0;
    }

    .pub-year-label {
      position: sticky;
      top: 20px;
      align-self: start;
      margin: 0;
      padding-top: 10px;
      border-top: 3px solid #d9333f;
      font-size: 34px;
      font-weight: 700;
      line-height: 1.1;
      color: #3a3d66;
    }

    .pub-year-label span {
      display: block;
      margin-top: 6px;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: #d9333f;
    }

    .pub-item {
      padding: 20px 24px;
      background: #fff;
      border-left: 3px solid transparent;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(58, 61, 102, 0.1);
      overflow-wrap: break-word;
      transition: border-color .2s ease, box-shadow .2s ease;
    }

    .pub-item + .pub-item {
      margin-top: 14px;
    }

    .pub-item:hover {
      border-left-color: #d9333f;
      box-shadow: 0 6px 18px rgba(58, 61, 102, 0.16);
    }

    .pub-item-title {
      margin: 0;
      font-size: 17px;
      font-weight: 600;
      line-height: 1.5;
      color: #3a3d66;
    }

    /* authors, then the link to the paper */
    .pub-item-body {
      margin-top: 8px;
      font-size: 14px;
      line-height: 1.7;
      color: #4a4c63;
    }

    .pub-item-body p {
      margin: 0 0 4px;
      font-size: 14px;
      line-height: 1.7;
      color: #4a4c63;
    }

    .pub-item-body p:last-child {
      margin-bottom: 0;
    }

    .pub-item-body strong {
      font-weight: 600;
      color: #3a3d66;
    }

    .pub-item-body a {
      font-size: 13px;
      color: #d9333f;
      overflow-wrap: anywhere;
    }

    .pub-item-body a:hover {
      color: #3a3d66;
      text-decoration: underline;
    }

    .pub-empty {
      padding: 30px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(58, 61, 102, 0.1);
      font-size: 15px;
      text-align: center;
      color: #5a5c75;
    }

    .pub-pagination {
      margin-top: 40px;
    }

    .pub-pagination .pagination {
      gap: 6px;
    }

    .pub-pagination .page-link {
      min-width: 40px;
      padding: 8px 12px;
      border: 1px solid #dfe0ec;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 500;
      text-align: center;
      color: #3a3d66;
    }

    .pub-pagination a.page-link:hover {
      border-color: #d9333f;
      background: #fff;
      color: #d9333f;
    }

    .pub-pagination .page-item.active .page-link {
      border-color: #3a3d66;
      background: #3a3d66;
      color: #fff;
    }

    @media (max-width: 767px) {
      .pub-year {
        grid-template-columns: 1fr;
        gap: 16px;
        padding: 26px 0;
      }

      .pub-year-label {
        position: static;
        display: flex;
        align-items: baseline;
        gap: 10px;
        font-size: 28px;
      }

      .pub-year-label span {
        margin-top: 0;
      }

      .pub-item {
        padding: 16px 18px;
      }

      .pub-item-title {
        font-size: 16px;
      }
    }
  </style>
  <!-- inner banner -->
  <div class="inner-banner-w3ls pub-banner text-right d-flex align-items-center">
    <div class="container">
      <h6 class="agileinfo-title">Publications </h6>
      <ol class="breadcrumb-parent d-flex justify-content-end">
        <li class="breadcrumb-nav">
          <a href="<?php echo base_url() ?>">Home</a>
        </li>
        <li class="breadcrumb-nav active  text-capitalize" aria-current="page">Publications</li>
      </ol>
    </div>
  </div>
  <!-- //inner banner -->

  <section class="pub-page py-5">
    <div class="container py-lg-4">
      <?php if (count($publicationList)) : ?>
        <div class="pub-list">
          <?php // One block per year; a year that runs over a page break is headed again on the next page ?>
          <?php $currentYear = null; ?>
          <?php foreach ($publicationList as $list) : ?>
            <?php if ($list->date !== $currentYear) : ?>
              <?php if ($currentYear !== null) : ?>
                </div>
              </section>
              <?php endif ?>
              <?php $currentYear = $list->date; ?>
              <section class="pub-year">
                <h3 class="pub-year-label"><?php echo $list->date ?><span>Publications</span></h3>
                <div class="pub-items">
            <?php endif ?>
            <article class="pub-item">
              <h4 class="pub-item-title"><?php echo $list->title ?></h4>
              <div class="pub-item-body"><?php echo $list->content ?></div>
            </article>
          <?php endforeach ?>
                </div>
              </section>
        </div>
      <?php else : ?>
        <p class="pub-empty">No publications to show right now.</p>
      <?php endif ?>

      <?php if ($paginationLinks) : ?>
        <nav class="pub-pagination" aria-label="Publication pages">
          <?php echo $paginationLinks ?>
        </nav>
      <?php endif ?>
    </div>
  </section>
  <!-- footer top -->
  <?php $this->load->view('front/layouts/footer');
  ?>