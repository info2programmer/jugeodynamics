<?php $this->load->view('front/layouts/head') ?>
<style>
  .home-page {
    background: #f5f6fa;
  }

  .home-section {
    padding: 70px 0;
  }

  .home-page h3.main-title-agile {
    color: #3a3d66;
  }

  /* group lead */
  .home-profile {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 14px rgba(58, 61, 102, 0.1);
    overflow: hidden;
  }

  /* the whole landscape photo beside the name, the text below both */
  .home-profile-top {
    display: grid;
    grid-template-columns: minmax(0, 11fr) minmax(0, 9fr);
    align-items: center;
  }

  .home-profile-photo img {
    display: block;
    width: 100%;
    height: auto;
  }

  .home-profile-head {
    padding: 30px 44px;
  }

  .home-profile-body {
    padding: 36px 44px 44px;
    border-top: 3px solid #d9333f;
  }

  .home-eyebrow {
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #d9333f;
  }

  .home-profile-name {
    font-size: 34px;
    font-weight: 700;
    line-height: 1.2;
    color: #3a3d66;
  }

  .home-profile-role {
    margin-top: 6px;
    font-size: 16px;
    font-weight: 500;
    line-height: 1.5;
    color: #4a4c63;
  }

  .home-honours {
    margin: 20px 0 0;
    padding: 16px 0 0;
    border-top: 1px solid #e3e4ee;
  }

  .home-honours li {
    position: relative;
    padding: 3px 0 3px 20px;
    font-size: 14px;
    font-weight: 500;
    color: #3a3d66;
  }

  .home-honours li:before {
    content: "";
    position: absolute;
    top: 11px;
    left: 0;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #d9333f;
  }

  .home-bio {
    column-count: 2;
    column-gap: 44px;
  }

  .home-bio p {
    margin-bottom: 14px;
    font-size: 15px;
    line-height: 1.8;
    color: #4a4c63;
  }

  .home-bio p:last-child {
    margin-bottom: 0;
  }

  /* group lead's statement */
  .home-quote {
    padding: 70px 0;
    border-bottom: 3px solid #d9333f;
    background:
      radial-gradient(ellipse 45% 70% at 22% 110%, rgba(217, 51, 63, 0.35), rgba(217, 51, 63, 0) 70%),
      linear-gradient(180deg, #3a3d66 0%, #2b2d4f 100%);
  }

  .home-quote blockquote {
    max-width: 860px;
    margin: 0 auto;
    text-align: center;
  }

  .home-quote blockquote > i {
    font-size: 30px;
    color: #d9333f;
  }

  .home-quote blockquote p {
    margin-top: 20px;
    font-family: 'Gentium Book Basic', serif;
    font-size: 23px;
    font-style: italic;
    line-height: 1.7;
    color: #fff;
  }

  .home-quote footer {
    margin-top: 26px;
    padding: 0;
    background: none;
  }

  .home-quote footer strong {
    display: block;
    font-size: 16px;
    font-weight: 600;
    color: #fff;
  }

  .home-quote footer span {
    font-size: 13px;
    color: #c3c5dd;
  }

  /* news */
  .home-news {
    margin-top: 30px;
  }

  .home-news-item {
    margin-bottom: 14px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(58, 61, 102, 0.1);
    overflow: hidden;
  }

  .home-news-head {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 16px 24px 16px 16px;
    color: #3a3d66;
    text-decoration: none;
  }

  .home-news-head:hover,
  .home-news-head:focus {
    color: #d9333f;
    text-decoration: none;
  }

  .home-news-date {
    flex: 0 0 auto;
    width: 78px;
    padding: 8px 4px;
    border-radius: 6px;
    background: #3a3d66;
    font-size: 11px;
    font-weight: 500;
    line-height: 1.3;
    letter-spacing: 0.5px;
    text-align: center;
    text-transform: uppercase;
    white-space: nowrap;
    color: #c3c5dd;
  }

  .home-news-date strong {
    display: block;
    font-size: 22px;
    font-weight: 700;
    line-height: 1.1;
    color: #fff;
  }

  .home-news-title {
    flex: 1 1 auto;
    min-width: 0;
    font-size: 17px;
    font-weight: 600;
    line-height: 1.4;
  }

  .home-news-head > i {
    flex: 0 0 auto;
    font-size: 14px;
    color: #d9333f;
    transition: transform .25s ease;
  }

  .home-news-head:not(.collapsed) > i {
    transform: rotate(180deg);
  }

  .home-news-body {
    margin-left: 114px;
    padding: 0 24px 22px 0;
    font-size: 15px;
    line-height: 1.8;
    color: #4a4c63;
    overflow-wrap: break-word;
  }

  .home-news-body p {
    margin-bottom: 10px;
    font-size: 15px;
    color: #4a4c63;
  }

  .home-news-body p:last-child {
    margin-bottom: 0;
  }

  .home-news-body img {
    max-width: 100%;
    height: auto;
  }

  .home-news-empty {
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
    .home-section,
    .home-quote {
      padding: 50px 0;
    }

    .home-profile-top {
      grid-template-columns: 1fr;
    }

    .home-profile-head {
      padding: 30px 44px 34px;
    }

    .home-bio {
      column-count: 1;
    }
  }

  @media (max-width: 575px) {
    .home-section,
    .home-quote {
      padding: 36px 0;
    }

    .home-profile-head {
      padding: 24px 20px 26px;
    }

    .home-profile-body {
      padding: 24px 20px 28px;
    }

    .home-profile-name {
      font-size: 27px;
    }

    .home-quote blockquote p {
      font-size: 19px;
    }

    .home-news-head {
      gap: 12px;
      padding: 12px 14px 12px 12px;
    }

    .home-news-date {
      width: 66px;
      font-size: 10px;
      letter-spacing: 0;
    }

    .home-news-title {
      font-size: 15px;
    }

    .home-news-body {
      margin-left: 0;
      padding: 0 16px 18px;
    }
  }
</style>

<body>
  <div class="se-pre-con"></div>
  <!-- header -->
  <?php $this->load->view('front/layouts/header') ?>
  <!-- //header -->
  <!-- banner -->
  <!-- Carousel -->
  <div class="row justify-content-center align-items-center no-gutters banner-agile">
    <div class="col-lg-12">
      <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
          <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
          <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
          <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
          <div class="carousel-item bg1 active">
            <div class="bnr-text-wthree">
              <!-- <h3 class="b-w3ltxt">the perfect theme for</h3>
              <p class="mx-auto text-capitalize mt-2 text-white">education and training center</p> -->
            </div>
          </div>
          <!-- slider text -->
          <div class="carousel-item bg2">
            <div class="bnr-text-wthree">
              <!-- <h3 class="b-w3ltxt">the perfect theme for</h3>
              <p class="mx-auto text-capitalize mt-2 text-white">education and training center</p> -->
            </div>
          </div>
          <!-- slider text -->
          <div class="carousel-item bg3">
            <div class="bnr-text-wthree">
              <!-- <h3 class="b-w3ltxt">the perfect theme for</h3>
              <p class="mx-auto text-capitalize mt-2 text-white">education and training center</p> -->
            </div>
          </div>
          <!-- slider text -->
        </div>
      </div>
      <!-- Carousel -->
      <!-- //banner -->
    </div>

  </div>
  <!-- //carousel -->
  <!-- //banner -->
  <!-- about -->
  <div class="home-page">
    <section class="home-section">
      <div class="container">
        <div class="home-profile">
          <div class="home-profile-top">
            <div class="home-profile-photo">
              <img src="<?php echo base_url() ?>beta/assets/front/images/a1.jpg" alt="Studying a rock outcrop in the field">
            </div>
            <div class="home-profile-head">
              <p class="home-eyebrow">Group Lead</p>
              <h2 class="home-profile-name">Nibir Mandal</h2>
              <p class="home-profile-role">Professor, Department of Geological Sciences, Jadavpur University</p>
              <ul class="home-honours">
                <li>Fellow, Indian National Science Academy</li>
                <li>Fellow, Indian Academy of Sciences</li>
                <li>Fellow, West Bengal Academy of Science and Technology</li>
              </ul>
            </div>
          </div>
          <div class="home-profile-body">
            <div class="home-bio">
              <p>
                Prof. Mandal’s research primarily aims at theorizing deformational and flow processes in the Earth's interior. A direction of his research deals with the kinematic analysis of ductile shear zones, and theoretically predicts the amount of transpression in orogenic systems. He proposed new hydrodynamic models for characterizing the flow perturbations around mechanically interacting rigid as well as deformable bodies. He has shown the process of flaw-controlled shear localization in heterogeneous rocks, emphasizing the role of different physical factors that control plastic strain localization around a pre-existing flaw. His study describes the mechanics of failure at the fault tips, resulting in the formation of damage zones.
              </p>
              <p>
                The current research interest of Professor Mandal involves the large scale flow systems in governing major geodynamic processes in the framework of geophysical fluid mechanics. Using computational fluid dynamics (CFD) simulations his work provides explanation to the dynamics of magmatic segmentation along mid-oceanic ridges (MORs), Rayleigh-Taylor instabilities in the Earth's interior, subduction zone settings. His theoretical and experimental studies show the mode of sequential thrusting in the upper crustal regime. His work demonstrates the nature of Himalayan dynamic topography as a function of the flow conditions induced by the underthrusting plate.
              </p>
              <p>
                Professor Mandal has been actively engaged on the research on computational mineral physics, in particular calculation of pressure-dependent physical properties, like elastic, seismic and electrical properties of silicates and oxides. Using density functional theory his studies evaluates phase stability of various mineral phases, for example wurtzite, zircon and its high pressure polymorphs, spinels and casseterite.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- //about -->

    <!-- quote -->
    <section class="home-quote">
      <div class="container">
        <blockquote>
          <i class="fas fa-quote-left" aria-hidden="true"></i>
          <p>Understanding the underlying physics of geodynamic processes, ranging from cation ordering in mantle mineral phases to making of mountains is the driving motivation of our research group. Like any other branch of sciences, we always endeavour into the exciting questions through theory and experiments. As a lead of this group, I dream of developing a strong platform for quantitative geosciences in India.</p>
          <footer>
            <strong>Prof. Nibir Mandal</strong>
            <span>Jadavpur University</span>
          </footer>
        </blockquote>
      </div>
    </section>
    <!-- //quote -->

    <!-- News Update -->
    <section class="home-section">
      <div class="container">
        <div class="title-section pb-4">
          <h3 class="main-title-agile">News Update</h3>
          <div class="title-line">
          </div>
        </div>
        <?php if (count($newsList) > 0) : ?>
          <div class="home-news" id="homeNews">
            <?php foreach ($newsList as $index => $list) : ?>
              <div class="home-news-item">
                <a class="home-news-head<?php echo $index === 0 ? '' : ' collapsed' ?>" role="button" data-toggle="collapse" data-parent="#homeNews" href="#homeNews<?php echo $list->id ?>" aria-expanded="<?php echo $index === 0 ? 'true' : 'false' ?>" aria-controls="homeNews<?php echo $list->id ?>">
                  <span class="home-news-date">
                    <strong><?php echo date('d', strtotime($list->created)) ?></strong>
                    <?php echo date('M Y', strtotime($list->created)) ?>
                  </span>
                  <span class="home-news-title"><?php echo $list->title ?></span>
                  <i class="fas fa-chevron-down" aria-hidden="true"></i>
                </a>
                <div id="homeNews<?php echo $list->id ?>" class="collapse<?php echo $index === 0 ? ' show' : '' ?>" data-parent="#homeNews">
                  <div class="home-news-body">
                    <?php echo $list->content ?>
                  </div>
                </div>
              </div>
            <?php endforeach ?>
          </div>
        <?php else : ?>
          <p class="home-news-empty">No news to show right now.</p>
        <?php endif ?>
      </div>
    </section>
    <!-- //News Update -->
  </div>
  <?php $this->load->view('front/layouts/footer');
  ?>