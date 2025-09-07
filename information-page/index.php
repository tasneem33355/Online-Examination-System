
<!DOCTYPE html>
<html>

<head>
  <title>Exams.T</title>
  <link rel="stylesheet"  href="index.css">
  <link rel="icon"  href="logoo.icon">
</head>

<body>
    <!--icons-->
    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
        <symbol xmlns="http://www.w3.org/200000/svg" id="circle-tick" viewBox="0 0 15 15" stroke-width="0.2">
          <path fill="none" stroke="currentColor" d="M4 7.5L7 10l4-5m-3.5 9.5a7 7 0 1 1 0-14a7 7 0 0 1 0 14Z" />
        </symbol>
 
        <symbol xmlns="http://www.w3.org/2000/symbol" id="location" viewBox="0 0 24 24">
          <path fill="currentColor" fill-rule="evenodd"
            d="M3.25 10.143C3.25 5.244 7.155 1.25 12 1.25c4.845 0 8.75 3.994 8.75 8.893c0 2.365-.674 4.905-1.866 7.099c-1.19 2.191-2.928 4.095-5.103 5.112a4.2 4.2 0 0 1-3.562 0c-2.175-1.017-3.913-2.92-5.103-5.112c-1.192-2.194-1.866-4.734-1.866-7.099M12 2.75c-3.992 0-7.25 3.297-7.25 7.393c0 2.097.603 4.392 1.684 6.383c1.082 1.993 2.612 3.624 4.42 4.469a2.7 2.7 0 0 0 2.291 0c1.809-.845 3.339-2.476 4.421-4.469c1.081-1.99 1.684-4.286 1.684-6.383c0-4.096-3.258-7.393-7.25-7.393m0 5a2.25 2.25 0 1 0 0 4.5a2.25 2.25 0 0 0 0-4.5M8.25 10a3.75 3.75 0 1 1 7.5 0a3.75 3.75 0 0 1-7.5 0"
            clip-rule="evenodd" />
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="phone" viewBox="0 0 24 24">
          <path fill="currentColor" fill-rule="evenodd"
            d="M4.718 3.092c1.226-1.291 3.254-1.05 4.268.384l1.26 1.784c.811 1.147.743 2.74-.225 3.76l-.245.257a.25.25 0 0 0-.002.006c-.013.036-.045.152-.013.372c.067.455.418 1.381 1.846 2.884c1.432 1.508 2.3 1.863 2.703 1.929a.608.608 0 0 0 .294-.007l.408-.43c.874-.92 2.236-1.101 3.335-.469l1.91 1.1c1.633.94 2.013 3.239.708 4.613l-1.42 1.495c-.443.467-1.048.866-1.795.94c-1.824.18-6.049-.055-10.478-4.719c-4.134-4.351-4.919-8.136-5.018-9.985l.666-.036l-.666.036c-.049-.914.358-1.697.894-2.262zm3.043 1.25c-.512-.724-1.433-.768-1.956-.217l-1.57 1.652c-.33.35-.505.75-.483 1.149c.08 1.51.731 4.952 4.607 9.032c4.064 4.28 7.809 4.4 9.244 4.259c.283-.028.575-.186.854-.48l1.42-1.495c.614-.646.453-1.808-.368-2.28l-1.91-1.1c-.513-.295-1.114-.204-1.499.202l-.456.48l-.527-.501c.527.5.527.501.526.502l-.001.001l-.003.004l-.007.006l-.014.014a1.007 1.007 0 0 1-.136.112c-.08.056-.186.119-.321.172c-.276.109-.64.167-1.091.094c-.878-.142-2.028-.773-3.55-2.376c-1.528-1.608-2.113-2.807-2.243-3.7c-.067-.454-.014-.817.084-1.092a1.591 1.591 0 0 1 .23-.427l.03-.037l.014-.015l.006-.007l.003-.003l.002-.001s0-.002.533.503l-.532-.505l.287-.302c.445-.469.51-1.263.088-1.86z"
            clip-rule="evenodd" />
          <path fill="currentColor"
            d="M13.26 1.88a.751.751 0 0 1 .861-.62c.025.005.107.02.15.03c.085.018.204.048.352.09c.297.087.712.23 1.21.458c.996.457 2.321 1.256 3.697 2.631c1.376 1.376 2.175 2.702 2.632 3.698c.228.498.37.912.457 1.21a5.727 5.727 0 0 1 .113.454l.005.031a.765.765 0 0 1-.617.878a.75.75 0 0 1-.86-.617a2.82 2.82 0 0 0-.081-.327a7.395 7.395 0 0 0-.38-1.004c-.39-.85-1.092-2.024-2.33-3.262c-1.237-1.238-2.411-1.939-3.262-2.329a7.394 7.394 0 0 0-1.003-.38a5.749 5.749 0 0 0-.318-.08a.759.759 0 0 1-.626-.861" />
          <path fill="currentColor" fill-rule="evenodd"
            d="M13.486 5.33a.75.75 0 0 1 .927-.516l-.206.721l.207-.72h.002l.004.001l.007.002l.02.007a2.995 2.995 0 0 1 .233.089c.146.062.345.158.59.303c.49.29 1.157.77 1.942 1.556c.785.785 1.267 1.453 1.556 1.942c.145.245.241.444.304.59a2.968 2.968 0 0 1 .089.233l.006.02l.002.008l.001.003v.002l-.72.207l.721-.206a.75.75 0 0 1-1.44.422l-.003-.01a3.67 3.67 0 0 0-.25-.504c-.224-.377-.626-.947-1.326-1.647c-.7-.7-1.27-1.102-1.646-1.325a3.674 3.674 0 0 0-.504-.25l-.01-.004a.75.75 0 0 1-.506-.925"
            clip-rule="evenodd" />
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="star" viewBox="0 0 512 512">
          <path fill="currentColor"
            d="M394 480a16 16 0 0 1-9.39-3L256 383.76L127.39 477a16 16 0 0 1-24.55-18.08L153 310.35L23 221.2a16 16 0 0 1 9-29.2h160.38l48.4-148.95a16 16 0 0 1 30.44 0l48.4 149H480a16 16 0 0 1 9.05 29.2L359 310.35l50.13 148.53A16 16 0 0 1 394 480" />
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="facebook" viewBox="0 0 24 24">
          <path fill="currentColor"
            d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z" />
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="youtube" viewBox="0 0 32 32">
          <path fill="currentColor"
            d="M29.41 9.26a3.5 3.5 0 0 0-2.47-2.47C24.76 6.2 16 6.2 16 6.2s-8.76 0-10.94.59a3.5 3.5 0 0 0-2.47 2.47A36.13 36.13 0 0 0 2 16a36.13 36.13 0 0 0 .59 6.74a3.5 3.5 0 0 0 2.47 2.47c2.18.59 10.94.59 10.94.59s8.76 0 10.94-.59a3.5 3.5 0 0 0 2.47-2.47A36.13 36.13 0 0 0 30 16a36.13 36.13 0 0 0-.59-6.74ZM13.2 20.2v-8.4l7.27 4.2Z" />
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="instagram" viewBox="0 0 256 256">
          <path fill="currentColor"
            d="M128 80a48 48 0 1 0 48 48a48.05 48.05 0 0 0-48-48Zm0 80a32 32 0 1 1 32-32a32 32 0 0 1-32 32Zm48-136H80a56.06 56.06 0 0 0-56 56v96a56.06 56.06 0 0 0 56 56h96a56.06 56.06 0 0 0 56-56V80a56.06 56.06 0 0 0-56-56Zm40 152a40 40 0 0 1-40 40H80a40 40 0 0 1-40-40V80a40 40 0 0 1 40-40h96a40 40 0 0 1 40 40ZM192 76a12 12 0 1 1-12-12a12 12 0 0 1 12 12Z" />
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="twitter" viewBox="0 0 24 24">
          <path fill="currentColor"
            d="M22.46 6c-.77.35-1.6.58-2.46.69c.88-.53 1.56-1.37 1.88-2.38c-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29c0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15c0 1.49.75 2.81 1.91 3.56c-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07a4.28 4.28 0 0 0 4 2.98a8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21C16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56c.84-.6 1.56-1.36 2.14-2.23Z" />
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="linkedin" viewBox="0 0 512 512">
          <path fill="currentColor"
            d="M444.17 32H70.28C49.85 32 32 46.7 32 66.89v374.72C32 461.91 49.85 480 70.28 480h373.78c20.54 0 35.94-18.21 35.94-38.39V66.89C480.12 46.7 464.6 32 444.17 32Zm-273.3 373.43h-64.18V205.88h64.18ZM141 175.54h-.46c-20.54 0-33.84-15.29-33.84-34.43c0-19.49 13.65-34.42 34.65-34.42s33.85 14.82 34.31 34.42c-.01 19.14-13.31 34.43-34.66 34.43Zm264.43 229.89h-64.18V296.32c0-26.14-9.34-44-32.56-44c-17.74 0-28.24 12-32.91 23.69c-1.75 4.2-2.22 9.92-2.22 15.76v113.66h-64.18V205.88h64.18v27.77c9.34-13.3 23.93-32.44 57.88-32.44c42.13 0 74 27.77 74 87.64Z" />
        </symbol>
        <symbol xmlns="http://www.w3.org/2000/svg" id="search" viewBox="0 0 512 512">
          <path fill="currentColor"
            d="M456.69 421.39L362.6 327.3a173.81 173.81 0 0 0 34.84-104.58C397.44 126.38 319.06 48 222.72 48S48 126.38 48 222.72s78.38 174.72 174.72 174.72A173.81 173.81 0 0 0 327.3 362.6l94.09 94.09a25 25 0 0 0 35.3-35.3M97.92 222.72a124.8 124.8 0 1 1 124.8 124.8a124.95 124.95 0 0 1-124.8-124.8" />
        </symbol>
      </svg>
    
      <!--header-->
      <header id="header" class="fixed-top">
        <nav class="header-top first-header bg-dark pt-2 pb-2 px-xl-5">
          <div class="container-fluid">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
              <ul class="info d-flex flex-wrap list-unstyled m-0">
                <li class="location text-white text-capitalize d-flex align-items-center me-4" style="font-size: 15px;">
                  <svg class="text-white me-1" width="18" height="18">
                    <use xlink:href="#location"></use>
                  </svg> Nasr City , Egypt
                </li>
                <li class="phone text-white text-capitalize d-flex align-items-center me-4" style="font-size: 15px;">
                  <svg class="text-white me-1" width="18" height="18">
                    <use xlink:href="#phone"></use>
                  </svg> 01099079940
                </li>
              </ul>
              <ul class="social-links d-flex flex-wrap list-unstyled m-0">
                <li class="social me-3">
                  <a href="https://www.facebook.com/tassnem.mohaned/">
                    <svg class="text-white me-1" width="18" height="18">
                      <use xlink:href="#facebook"></use>
                    </svg>
                  </a>
                </li>
                <li class="social me-3">
                  <a href="#">
                    <svg class="text-white me-1" width="18" height="18">
                      <use xlink:href="#twitter"></use>
                    </svg>
                  </a>
                </li>
                <li class="social me-3">
                  <a href="https://www.linkedin.com/in/tasneem-mohamed-b67b9a308?lipi=urn%3Ali%3Apage%3Ad_flagship3_profile_view_base%3B2lprpFD4S9%2BG7JVdaOYEuw%3D%3D">
                    <svg class="text-white me-1" width="18" height="18">
                      <use xlink:href="#linkedin"></use>
                    </svg>
                  </a>
                </li>
                <li class="social me-3">
                  <a href="#">
                    <svg class="text-white me-1" width="18" height="18">
                      <use xlink:href="#instagram"></use>
                    </svg>
                  </a>
                </li>
                <li class="social me-3">
                  <a href="#">
                    <svg class="text-white me-1" width="18" height="18">
                      <use xlink:href="#youtube"></use>
                    </svg>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </nav>
        <nav id="primary-header" class="navbar second-header navbar-expand-lg py-2 px-xl-5">
          <div class="container-fluid">
           
            <div class="header-bottom offcanvas offcanvas-end"  > 
              <div class="offcanvas-body align-items-center justify-content-end">
                <ul class="navbar-nav mb-2 mb-lg-0">
                  <li class="nav-item px-4">
                    <a class="nav-link active p-0" aria-current="page" href="index.php">Home</a>
                  </li>
                  <li class="nav-item px-4">
                    <a class="nav-link p-0" href="#About-Us">About Us</a>
                  </li>
                  <li class="nav-item px-4">
                    <a class="nav-link p-0" href="#OurExams">Our-Exames</a>
                  </li>
                  <li class="nav-item px-4">
                    <a class="nav-link p-0" href="#">Contact-Us</a>
                  </li>
                  <li class="nav-item px-4">
                    <a class="nav-link p-0" href="#exam">Exam Specialization</a>
                  </li>
                  <li class="nav-item search-dropdown ms-3 ms-lg-5 dropdown">
                    <a class="nav-link p-0 search dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                      aria-expanded="false">
                      <svg class="search" width="24" height="24">
                        <use xlink:href="#search"></use>
                      </svg>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end animate slide mt-3 border-0 p-3 shadow">
                      <li class="position-relative d-flex align-items-center p-0">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                        <button class="btn btn-primary position-absolute end-0" type="submit">
                          <svg class="search" width="24" height="24">
                            <use xlink:href="#search"></use>
                          </svg>
                        </button>
                      </li>
                    </ul>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </nav>
      </header>
    
<!--home-->
  <section id="slider">
    <div class="swiper slider position-relative">
        <div class="swiper-wrapper">
            <div class="swiper-slide d-flex"
            style="background-image: url(hopag.jpeg); background-size: cover; background-repeat: no-repeat; height: 90vh; background-position: center; height: 90vh;">
            <div class="banner-content text-center m-auto">
                <h2 class="text-white display-1 fw-bolder lh-1">Unlock Your Future Success</h2>
                <br> <br>
            </div>
            </div>

        </div>
    </div>
  </section>

 <!--3images-->
  <section id="features" class="z-1">
    <div class="container ">    
        <div class="row g-lg-0 mt-5 mt-lg-0">
            <div class="col-md-4 text-center">
                <img src="hopag.jpeg" class="img-fluid1" style='height: 117px; width: 230px;' alt="img">
                <p class="text-white py-3 m-0 bg-primary" style='height: 80px;'>Exams at the highest level</p>
            </div>
            <div class="col-md-4 text-center">
                <img src="p2.jpg" class="img-fluid1" style='height: 117px; width: 230px;' alt="img">
                <p class="text-white py-3 m-0 bg-tertiary" style='height: 80px;'>Skills for Professional Success</p>
            </div>
            <div class="col-md-4 text-center">
                <img src="p3.jpg"  class="img-fluid1" style='height: 117px; width: 230px;' alt="img">
                <p class="text-white py-3 m-0 bg-secondary" style='height: 80px;'>Supportive Environment exam.T</p>
            </div>
        </div>
    </div> 
  </section>
 
  <section id="about" class="bg-background position-relative"> 
  <a name="About-Us"></a>
        <div class="container">
            <h2 color="black" >About-Us</h2>
            <br>
            <div class="row align-items-center g-lg-5">
                <!--about us-->
                <div class="col-md-6">
                    <div class="feature d-flex">
                        <div class="me-4">
                            <svg class="" width="100" height="100">
                            <use xlink:href="#circle-tick"></use>
                            </svg>
                        </div>
                        <div>
                            <h6>Featured Programs</h6>
                            <p>
                                Discover our acclaimed exams designed to unlock your  potential.
                                From advanced academic courses to a rich tapestry of extracurricular activitie.
                                we simplify all moving parts so that you can conduct your exams safely and with confidence without technical complexity.
                            </p>
                        </div>
                    </div>

                    <div class="feature d-flex mt-4">
                        <div class="me-4">
                            <svg class="" width="100" height="100">
                            <use xlink:href="#circle-tick"></use>
                            </svg>
                        </div>
                        <div>
                            <h6>What we offer to our customers</h6>
                            <p>
                                With Online Exam.T, exams are automatically graded with the results instantly available to students,
                                so that teachers don’t have to spend hours in grading. You can also give instant feedback based on the answers
                                to make the assessment systems more engaging. Track individual learner performance in auto-generated
                                reports. View details such as the total time taken to complete the quiz, the total number of attempts made, previous scores, and more.
                            </p>
                        </div>
                    </div>
                </div>

            <!--welcome-->    
                <div class="col-md-6 mt-5">
                    <div class="bg-primary p-5">
                        <h4 class="text-white mt-3">Welcome</h4>
                        <p class="text-white my-4">Welcome to our company , where excellence meets innovation. Our commitment to
                        fostering academic achievement, personal growth, and community engagement sets us apart. Explore a
                        transformative educational journey that prepares you for a future of limitless possibilities.With Online Exam T,
                        exams are automatically graded with the results instantly available to students,
                            so that teachers don’t have to spend hours in grading. You can also give instant feedback based on
                            the answers to make the assessment systems more engaging. </p>
                        <!--a href="#" class="text-white text-uppercase mb-3 fs-6 text-decoration-underline">Read more</a-->
                    </div>
                </div>
            </div>

        <br> <br> <br> <br><br><br><br><br><br>
        </div>
    <section id="courses" class="z-1">
        <div class="container">
            <h3 class="display-5 text-center fw-semibold">These are just a few ways you can use Online Exam.T</h3>
            <br><br><br><br><br>
            <div class="row g-lg-0 mt-4">
                <div class="col-md-4 text-center">
                    <img src="exams1.jpg" class="img-fluid" alt="img">
                    <a href="#"><p class="text-white py-3 m-0 bg-primary">Final examinations </p></a>
                </div>
                <div class="col-md-4 text-center">
                    <img src="exams2.jpg" class="img-fluid" alt="img">
                    <a href="#"><p class="text-white py-3 m-0 bg-tertiary">Quizzes and  exams</p></a>
                </div>
                <div class="col-md-4 text-center">
                    <img src="exams3.jpg" class="img-fluid" alt="img">
                    <a href="#"><p class="text-white py-3 m-0 bg-secondary">Entrance exams,Essays and homework </p></a>
                </div>
            </div>
        </div>
    </section>
</section>

    <!--our exame-->
  <div  id="db622fb"  data-element_type="widget" data-widget_type="html.default">
  <a name="OurExams"></a>
    <br> <br>
    <h3 class="display-5 text-center fw-semibold"> --Our Exams-- </h3>
    <a name="exam"></a>
    <br> <br>
    
    <div class="elementor-widget-container">
        <div class="ec-subject-tabs">
            <ul class="ec-subject-tabs__chips">
            <li data-id="ecSubjectMath" class="ec-subject-tabs__chips__chip ec-subject-tabs__chips__chip__active">
            <p class="ec-subject-tabs__chips__chip__label"> Mathematics</p>
            </li>
            <li data-id="ecSubjectPhysics" class="ec-subject-tabs__chips__chip">
            <p class="ec-subject-tabs__chips__chip__label">Physics</p>
            </li>
            <li data-id="ecSubjectChemistry" class="ec-subject-tabs__chips__chip">
            <p class="ec-subject-tabs__chips__chip__label">Chemistry</p>
            </li>
            <li data-id="ecSubjectEnglish" class="ec-subject-tabs__chips__chip">
            <p class="ec-subject-tabs__chips__chip__label">English</p>
            </li>
            <li data-id="ecSubjectComputerProgramming" class="ec-subject-tabs__chips__chip">
            <p class="ec-subject-tabs__chips__chip__label">Computer science</p>  
            </li>
            </ul>
                <div class="ec-subject-tabs__content-wrapper">
                    <div class="ec-subject-tabs__content ec-subject-tabs__content__active" id="tab-content__ecSubjectMath">
                        <div class="ec-subject-tabs__content__testimonial">
                            <div class="ec-subject-tabs__content__testimonial__quote-box">
                                <h4>Mathematics</h4>
                                <h5>Math Practice Tests</h5>
                                <p>Here are some interactive math practice tests to help you prepare for Engineering math tests.  Practice makes perfect and its no different with math. You should finish these exame in 1 hour. Math is an exercise that is best learned through working through problems to find solutions.</p>
                                <p><span style="text-decoration: underline;"><strong>Differential Calculus</strong></span></p>
                                <p ><a href="#" >Differential Calculus - Level 1</a></p>
                                <p><a href="#">Differential Calculus - Level 2</a></p>
                                <p><a href="#">Differential Calculus - Level 3</a></p>
                                <p><span style="text-decoration: underline;"><strong>Partial Differentiation</strong></span></p>
                                <p><a href="#">Partial Differentiation - Level 1</a></p>
                                <p><a href="#">Partial Differentiation - Level 2</a></p>
                                <p><span style="text-decoration: underline;"><strong>Maxima and Minima</strong></span></p>
                                <p><a href="#">Maxima and Minima - Level 1</a></p>
                                <p><a href="#">Maxima and Minima - Level 2</a></p>
                                <p><span style="text-decoration: underline;"><strong>Curve Tracing</strong></span></p>
                                <p><a href="#">Curve Tracing - Level 1</a></p>
                                <p><a href="#">Curve Tracing - Level 2</a></p>
                                <p><span style="text-decoration: underline;"><strong>Miscellaneous</strong></span></p>
                                <p><a href="#">Math Concept Problems</a></p>
                                <p><a href="#">Combined Basic Math and Concept Problems</a></p>	
                            </div>
                        </div>
                    </div>

                <!--physics-->
                    <div class="ec-subject-tabs__content" id="tab-content__ecSubjectPhysics">
                        <div class="ec-subject-tabs__content__testimonial">
                            <div class="ec-subject-tabs__content__testimonial__quote-box">
                                <h4>Physics</h4>
                                <h5>Physics Practice Tests</h5>
                                <p>Our 1000+ multiple choice questions and answers (MCQs) on "Engineering Physics - I" (along with 1000+ MCQs on "Engineering Physics - II") focuses on all chapters of Engineering Physics covering 200+ topics. One can read MCQs on Engineering Physics - II here. You should finish these exame in 1 hour . This way of systematic learning will prepare you easily for Engineering Physics - I exams, contests, online tests, quizzes, MCQ-tests, viva-voce, interviews, and certifications.</p>
                                <p><span style="text-decoration: underline;"><strong>Laws of Motion</strong></span></p>
                                <p ><a href="../exams/exams.html" >Laws of Motion - Level 1</a></p>
                                <p><a href="#">Laws of Motion - Level 2</a></p>
                                <p><a href="#">Laws of Motion - Level 3</a></p>
                                <p><span style="text-decoration: underline;"><strong>Nature of Physical World</strong></span></p>
                                <p><a href="#">Nature of Physical World - Level 1</a></p>
                                <p><a href="#">Nature of Physical World - Level 2</a></p>
                                <p><span style="text-decoration: underline;"><strong>Gravitation</strong></span></p>
                                <p><a href="#">Gravitation - Level 1</a></p>
                                <p><a href="#">Gravitation - Level 2</a></p>
                                <p><span style="text-decoration: underline;"><strong>Kinematics</strong></span></p>
                                <p><a href="#">Kinematics - Level 1</a></p>
                                <p><a href="#">Kinematics - Level 2</a></p>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="ec-subject-tabs__content" id="tab-content__ecSubjectChemistry">
                    <div class="ec-subject-tabs__content__testimonial">
                        <div class="ec-subject-tabs__content__testimonial__quote-box">
                            <h4>Chemistry</h4>
                            <h5>Chemistry Practice Tests</h5>
                            <p>Our 1000+ multiple choice questions and answers (MCQs) on "Engineering Chemistry - I" (along with 1000+ MCQs on "Engineering Chemistry - II") focuses on all chapters of Engineering Chemistry covering 200+ topics. One can read MCQs on Engineering Chemistry - II here. You should finish these exame in 1 hour. This way of systematic learning will prepare you easily for Engineering Chemistry - I exams, contests, online tests, quizzes, MCQ-tests, viva-voce, interviews, and certifications.</p>
                            <p><span style="text-decoration: underline;"><strong>Atoms to Molecules to Material’s for Engineers</strong></span></p>
                            <p ><a href="#" >Atoms to Molecules to Material’s for Engineers - Level 1</a></p>
                            <p><a href="#">Atoms to Molecules to Material’s for Engineers - Level 2</a></p>
                            <p><a href="#">Atoms to Molecules to Material’s for Engineers - Level 3</a></p>
                            <p><span style="text-decoration: underline;"><strong>Structure and Stereostructure of Molecules</strong></span></p>
                            <p><a href="#">Structure and Stereostructure of Molecules - Level 1</a></p>
                            <p><a href="#">Structure and Stereostructure of Molecules - Level 2</a></p>
                            <p><span style="text-decoration: underline;"><strong>Materials and their Properties</strong></span></p>
                            <p><a href="#">Materials and their Properties - Level 1</a></p>
                            <p><a href="#">Materials and their Properties - Level 2</a></p>
                            <p><span style="text-decoration: underline;"><strong>Methods of Purification</strong></span></p>
                            <p><a href="#">Methods of Purification - Level 1</a></p>
                            <p><a href="#">Methods of Purification - Level 2</a></p>
                        </div>
                    </div>
                </div>



                <div class="ec-subject-tabs__content" id="tab-content__ecSubjectEnglish">
                    <div class="ec-subject-tabs__content__testimonial">
                        <div class="ec-subject-tabs__content__testimonial__quote-box">
                            <h4>English</h4>
                            <h5>English Practice Tests</h5>
                            <p>Improve your exam skills and achieve better results with our practice materials. Test-English will help you with your Cambridge KEY, Cambridge Preliminary, Cambridge First, IELTS, or TOEFL iBT exam . You should finish these exame in 1 hour.</p>
                            <p><span style="text-decoration: underline;"><strong>Exams</strong></span></p>
                            <p ><a href="#" >A2 Key (KET)</a></p>
                            <p><a href="#">B1 Preliminary (PET)</a></p>
                            <p><a href="#">B2 First (FCE)</a></p>
                            <p><a href="#">IELTS</a></p>
                            <p><a href="#">TOEFL iBT</a></p>
                        
                        </div>   
                    </div>
                </div>

                <div class="ec-subject-tabs__content" id="tab-content__ecSubjectComputerProgramming">
                    <div class="ec-subject-tabs__content__testimonial">
                        <div class="ec-subject-tabs__content__testimonial__quote-box">
                            <h4>ComputerProgramming</h4>
                            <h5>ComputerProgramming Practice Tests</h5>
                            <p>We have covered multiple choice questions on several computer science topics like C programming, algorithms, data structures, computer networks, aptitude mock tests, etc. Practice for computer science topics by solving these practice mcq questions. You should finish these exame in 1 hour</p>
                            <p><span style="text-decoration: underline;"><strong>C Programming Mock Tests</strong></span></p>
                            <p ><a href="#" >C Programming Mock Tests - Level 1</a></p>
                            <p><a href="#">C Programming Mock Tests - Level 2</a></p>
                            <p><a href="#">C Programming Mock Tests - Level 3</a></p>
                            <p><span style="text-decoration: underline;"><strong>Data Structures Mock Tests</strong></span></p>
                            <p><a href="#">Data Structures Mock Tests - Level 1</a></p>
                            <p><a href="#">Data Structures Mock Tests - Level 2</a></p>
                            <p><span style="text-decoration: underline;"><strong> Java Programming Mock Tests</strong></span></p>
                            <p><a href="#"> Java Programming Mock Tests - Level 1</a></p>
                            <p><a href="#"> Java Programming Mock Tests - Level 2</a></p>
                            <p><span style="text-decoration: underline;"><strong>Python Programming Mock Tests</strong></span></p>
                            <p><a href="#">Python Programming Mock Tests - Level 1</a></p>
                            <p><a href="#">Python Programming Mock Tests - Level 2</a></p>  
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<style>

.ec-subject-tabs__chips {
display: flex;
flex-direction: row;
flex-wrap: wrap;
justify-content: center;
max-width: 1100px;
margin: auto;

}

.ec-subject-tabs__chips__chip {
display: flex;
border: 1px solid #D8D8D8;
border-radius: 50px;
padding: 0px 12px;
box-shadow: 1px 1px 10px 2px rgba(0, 0, 0, 0.04);
margin-right: 12px;
margin-bottom: 12px;
align-items: center;
cursor: pointer;
transition: 0.4s;
background-color: rgb(233, 216, 195);
}

.ec-subject-tabs__chips__chip:hover {
background-color: #F3F3F3;
}

.ec-subject-tabs__chips__chip__active {
border: 1px solid #0092E3; /** blue-600 */
background-color: #EDFBFF; /** blue-50 */
box-shadow: none;
}

.ec-subject-tabs__chips__chip__active:hover {
border: 1px solid #0092E3; /** blue-600 */
background-color: #EDFBFF; /** blue-50 */
box-shadow: none;
cursor: default;
}

.ec-subject-tabs__chips__chip .ec-subject-tabs__chips__chip__label {
margin: 0;
font-size: 16px;
color: #00437E; /** blue-800 */
}

.ec-subject-tabs__chips__chip__icon {
margin-right: 6px;
margin-top: 6px;
}

.ec-subject-tabs__content {
   
display: none;
margin-top: 32px;
margin-left: 32%;
}

.ec-subject-tabs__content__testimonial .ec-floating-img {
max-width: 520px;
position: absolute;
bottom: 0px;
right: 0px;
}

.ec-subject-tabs__content__list {
padding: 44px;
}

.ec-subject-tabs__content__list li {
display: flex;
max-width: 450px;
margin-bottom: 12px;
align-items: start;
}

.ec-subject-tabs__content__list li img {
margin-top: 2px;
}

.ec-subject-tabs__content__list li p {
margin-bottom: 0;
margin-left: 8px;
}

.ec-subject-tabs__content__testimonial {
position: relative;
width: 100%;
}

.ec-subject-tabs__content__active {
display: flex;
}

.ec-subject-tabs__content__testimonial__quote-box {
background-color: #bb9c76fd; 
background-image: url(bg.png);
box-shadow: 4px 4px 15px 8px rgba(0, 0, 0, 0.05);
border-radius: 12px;
padding: 24px 32px;
display: inline-block;
margin-left: 24px;
max-width: 450px;
margin-bottom: 120px;
margin-right: 120px;
position: relative;
z-index: 1;
}

.ec-subject-tabs__content__testimonial__quote-box h4 {
font-size: 18px;
font-weight: bold;
color: #2C3848; /** blue-gray-800 */
margin-bottom: 0;
}

.ec-subject-tabs__content__testimonial__quote-box h5 {
font-size: 16px;
line-height: 145%;
color: #5C687E; /** blue-gray-600 */
margin-bottom: 12px;
}

.ec-subject-tabs__content__testimonial__quote-box p {
font-size: 16px;
line-height: 145%;
}

.ec-subject-tabs__content__testimonial__quote-box ul {
margin-bottom: 12px;
}

.ec-subject-tabs__content__testimonial__quote-box li {
font-size: 16px;
margin-bottom: 4px;
}

.ec-subject-tabs__content__testimonial__quote-box .link-wrapper {
display: flex;
align-items: center;
}

.ec-subject-tabs__content__testimonial__quote-box a {
font-size: 16px;
margin-right: 8px;
}

@media (max-width: 768px) {

.ec-subject-tabs__chips {
padding: 0;
}

.ec-subject-tabs__content {
flex-direction: column;
}

.ec-subject-tabs__content__testimonial__quote-box {
margin-right: 0px;
margin-left: 0;
}
}

</style>

<script>

const ecTabs = {
init: function(){
const nav_items = document.getElementsByClassName('ec-subject-tabs__chips__chip');
for(let i = 0; i < nav_items.length; i++) {
nav_items[i].addEventListener('click', ecTabs.tab)
}
},
tab: function(){
const ecSubjectTabId = this.getAttribute("data-id");

const active_nav = document.getElementsByClassName('ec-subject-tabs__chips__chip__active');
while (active_nav.length > 0){
active_nav[0].classList.remove('ec-subject-tabs__chips__chip__active');
}
this.classList.add('ec-subject-tabs__chips__chip__active');

const active_content = document.getElementsByClassName('ec-subject-tabs__content__active');
while (active_content.length > 0){
active_content[0].classList.remove('ec-subject-tabs__content__active');
}
document.getElementById('tab-content__' + ecSubjectTabId).classList.add('ec-subject-tabs__content__active');
},
}

ecTabs.init();


</script>	

 <footer>
    <hr class="text-white">
    <div class="container">
      <div class="footer-bottom d-md-flex justify-content-between py-4">
        <p class="text-white mb-0">© 2024 Exams.T - All rights reserved</p>
        <p class="text-white mb-0">Happy to have you join us </p>
      </div>
    </div>
  </footer>
<style>
    footer{
        background-color:  #bb9c76fd;
    }

</style>
</body>

</html>

