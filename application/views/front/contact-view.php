<?php $this->load->view('front/layouts/head') ?>

<body>
    <div class="se-pre-con"></div>
    <!-- header -->
    <?php $this->load->view('front/layouts/header') ?>
    <!-- //header -->
    <style>
        .contact-banner {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(ellipse 45% 70% at 22% 110%, rgba(217, 51, 63, 0.35), rgba(217, 51, 63, 0) 70%),
                linear-gradient(180deg, #3a3d66 0%, #2b2d4f 100%);
        }

        .contact-page {
            background: #f5f6fa;
        }

        .contact-page h3.main-title-agile {
            color: #3a3d66;
        }

        /* where to find the group on the left, the message form on the right */
        .contact-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 3fr);
            margin-top: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 14px rgba(58, 61, 102, 0.1);
            overflow: hidden;
        }

        .contact-info {
            padding: 40px 36px;
            border-bottom: 3px solid #d9333f;
            background: linear-gradient(180deg, #3a3d66 0%, #2f3157 100%);
        }

        .contact-info h4,
        .contact-form-card h4 {
            margin: 0 0 6px;
            font-size: 22px;
            font-weight: 600;
            line-height: 1.3;
            text-align: left;
        }

        .contact-info h4 {
            color: #fff;
        }

        .contact-info > p {
            font-size: 14px;
            line-height: 1.7;
            color: #c3c5dd;
        }

        .contact-list {
            margin: 28px 0 0;
            padding: 0;
            list-style: none;
        }

        .contact-list li {
            display: flex;
            gap: 16px;
            padding: 18px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            font-size: 15px;
        }

        .contact-list i {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 6px;
            background: #d9333f;
            color: #fff;
            font-size: 15px;
        }

        .contact-list div {
            min-width: 0;
        }

        .contact-list strong {
            display: block;
            margin-bottom: 2px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #c3c5dd;
        }

        .contact-list address,
        .contact-list a,
        .contact-list span {
            margin: 0;
            font-size: 15px;
            font-style: normal;
            line-height: 1.7;
            color: #fff;
            overflow-wrap: anywhere;
        }

        .contact-list a:hover {
            color: #fff;
            text-decoration: underline;
        }

        .contact-form-card {
            padding: 40px 44px 44px;
        }

        .contact-form-card h4 {
            color: #3a3d66;
        }

        .contact-form-card > p {
            font-size: 14px;
            line-height: 1.7;
            color: #5a5c75;
        }

        .contact-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px 20px;
            margin-top: 24px;
        }

        .contact-field-wide {
            grid-column: 1 / -1;
        }

        .contact-form label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #3a3d66;
        }

        .contact-form label span {
            font-weight: 400;
            color: #7a7c93;
        }

        .contact-form input,
        .contact-form textarea {
            display: block;
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #d5d7e6;
            border-radius: 6px;
            background: #fafbfd;
            font-family: inherit;
            font-size: 15px;
            line-height: 1.5;
            color: #2b2d4f;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .contact-form textarea {
            min-height: 150px;
            resize: vertical;
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: #3a3d66;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(58, 61, 102, 0.15);
            outline: none;
        }

        .contact-actions {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .contact-actions button {
            flex: 0 0 auto;
            padding: 12px 34px;
            border: 0;
            border-radius: 6px;
            background: #d9333f;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            transition: background .2s ease;
        }

        .contact-actions button:hover {
            background: #b92a35;
        }

        .contact-actions button:disabled {
            background: #9a9cb3;
            cursor: default;
        }

        .contact-status {
            font-size: 14px;
            line-height: 1.5;
            color: #2e7d4f;
        }

        .contact-status.error {
            color: #c22a35;
        }

        /* this page has its own message form, so the footer's copy is not repeated */
        .footer-top .wthree-form-left {
            display: none;
        }

        @media (max-width: 991px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 575px) {
            .contact-info {
                padding: 28px 20px;
            }

            .contact-form-card {
                padding: 28px 20px 30px;
            }

            .contact-form {
                grid-template-columns: 1fr;
            }

            .contact-actions {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }
        }
    </style>
    <!-- inner banner -->
    <div class="inner-banner-w3ls contact-banner text-right d-flex align-items-center">
        <div class="container">
            <h6 class="agileinfo-title">contact us </h6>
            <ol class="breadcrumb-parent d-flex justify-content-end">
                <li class="breadcrumb-nav">
                    <a href="<?php echo base_url() ?>">Home</a>
                </li>
                <li class="breadcrumb-nav active  text-capitalize" aria-current="page">Contact us</li>
            </ol>
        </div>
    </div>
    <!-- //inner banner -->
    <!-- contact -->
    <section class="contact-page py-5">
        <div class="container py-lg-4">
            <div class="title-section pb-4">
                <h3 class="main-title-agile">contact us</h3>
                <div class="title-line">
                </div>
            </div>

            <div class="contact-grid">
                <div class="contact-info">
                    <h4>Find us</h4>
                    <p>Geodynamics research group, Jadavpur University</p>
                    <ul class="contact-list">
                        <li>
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                            <div>
                                <strong>Location</strong>
                                <address>G-III-3,<br>Department of Geological Sciences,<br>188, Raja S.C. Mallick Rd,<br>Kolkata 700032, West Bengal, India</address>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-phone" aria-hidden="true"></i>
                            <div>
                                <strong>Phone</strong>
                                <span>033- 244 2364</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-envelope" aria-hidden="true"></i>
                            <div>
                                <strong>Email</strong>
                                <a href="mailto:nibirmandal@yahoo.co.in">nibirmandal@yahoo.co.in</a>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="contact-form-card">
                    <h4>Send us a note</h4>
                    <p>Write to the group and we will get back to you by email.</p>
                    <form class="contact-form" id="contactForm" novalidate>
                        <div>
                            <label for="contactName">Name</label>
                            <input type="text" id="contactName" name="name" autocomplete="name" required>
                        </div>
                        <div>
                            <label for="contactEmail">Email</label>
                            <input type="email" id="contactEmail" name="email" autocomplete="email" required>
                        </div>
                        <div class="contact-field-wide">
                            <label for="contactPhone">Phone <span>(optional)</span></label>
                            <input type="tel" id="contactPhone" name="phone" autocomplete="tel">
                        </div>
                        <div class="contact-field-wide">
                            <label for="contactMessage">Message</label>
                            <textarea id="contactMessage" name="message" rows="5" required></textarea>
                        </div>
                        <div class="contact-field-wide contact-actions">
                            <button type="submit">Send message</button>
                            <span class="contact-status" id="contactStatus" role="status" aria-live="polite"></span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- //contact -->
    <script>
        // Sends the note through the same endpoint as the footer form on the other pages
        (function() {
            var form = document.getElementById('contactForm');
            var status = document.getElementById('contactStatus');
            var button = form.querySelector('button');
            var show = function(text, isError) {
                status.textContent = text;
                status.classList.toggle('error', !!isError);
            };
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                if (!form.name.value.trim() || !form.email.value.trim() || !form.message.value.trim()) {
                    show('Please fill in your name, email and message.', true);
                    return;
                }
                if (!form.email.checkValidity()) {
                    show('Please enter a valid email address.', true);
                    return;
                }
                button.disabled = true;
                show('Sending...');
                fetch('<?php echo base_url() ?>welcome/SendMessage', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams(new FormData(form)).toString()
                }).then(function(response) {
                    if (!response.ok) {
                        throw new Error('HTTP ' + response.status);
                    }
                    return response.json();
                }).then(function(result) {
                    if (result.status != 1) {
                        throw new Error('not sent');
                    }
                    form.reset();
                    show('Your message has been sent. Thank you.');
                }).catch(function() {
                    show('The message could not be sent. Please try again or email us directly.', true);
                }).then(function() {
                    button.disabled = false;
                });
            });
        })();
    </script>
    <?php $this->load->view('front/layouts/footer');
