@extends('layouts.app')
@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

<style>
  .about-us__content .image{
    min-height: 400px;
  }
  .about-us__content .image img{
    height: 100px;
  }
  .image-wrapper img{
    width: 300px;
    height: 200px;
  }
</style>
<main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="contact-us container">
      <div class="mw-930">
        <h2 class="page-title">About US</h2>
      </div>
      <div class="image">
        <img loading="lazy" class="w-80 h-auto d-block" src="assets/images/about/about.jpg" alt="Hello" />
      </div>

      <br>
      <hr>
      <div class="about-us__content pb-5 mb-5">
        <div class="mw-930">
          <h3 class="mb-3 mt-3">OUR BRAND</h3>
          <p class="fs-6 mb-4" style='font-family: "Montserrat", sans-serif;
              font-optical-sizing: auto;
              font-weight: 400;
              font-style: normal;'
              >At PETONURI, we’re all about helping you rock your style with confidence. Our bags are not just stylish, but also made with high-quality materials to ensure durability and functionality.</p>
          <p class="fs-6 mb-4" style='font-family: "Montserrat", sans-serif;
              font-optical-sizing: auto;
              font-weight: 400;
              font-style: normal;'>Our mission is to create stylish and high-quality bags that not only elevate your fashion game but also boost your confidence.</p>
            <p class="fs-6 mb-4" style='font-family: "Montserrat", sans-serif;
              font-optical-sizing: auto;
              font-weight: 400;
              font-style: normal;'>We understand that a great bag is more than just a fashion statement, it’s a reflection of your personal style and a way to express yourself. 
              That’s why we carefully design each bag with attention to detail, using premium materials to ensure durability and functionality. 
          Whether you're looking for a chic  handbag for a night out or a spacious shoulder bag for your daily adventures, we've got you covered.
          Our diverse collection offers a range of styles, colors and size to suit every occation and preference.</p>
          {{-- <div class="row mb-3">
            <div class="col-md-6">
              <h5 class="mb-3">Our Mission</h5>
              <p class="mb-3">Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
            </div>
            <div class="col-md-6">
              <h5 class="mb-3">Our Vision</h5>
              <p class="mb-3">Quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
            </div>
          </div> --}}
        </div>
        <div class="mw-930 d-lg-flex align-items-lg-center ">
          <div class="image-wrapper col-lg-6 mt-4">
            <img class="h-auto" loading="lazy" src="assets/images/about/about-bg.jpg" alt="">
          </div>
          <div class="content-wrapper col-lg-6 px-lg-4">
            <h3 class="mb-3 mt-3">Our Story</h3>
            <p class="fs-6 mb-4" style='font-family: "Montserrat", sans-serif;
              font-optical-sizing: auto;
              font-weight: 400;
              font-style: normal;'>We understand that a great bag is more than just a fashion statement, it’s a reflection of your personal style and a way to express yourself. 
              That’s why we carefully design each bag with attention to detail, using premium materials to ensure durability and functionality. </p>
          </div>
        </div>

        <div class="mw-930 d-lg-flex align-items-lg-center ">
          <div class="content-wrapper col-lg-6 px-lg-4">
            <h3 class="mb-3">Rooted in Nigeria, Crafted by Hand</h3>
            <p class="fs-6 mb-4" style='font-family: "Montserrat", sans-serif;
              font-optical-sizing: auto;
              font-weight: 400;
              font-style: normal;'>Every Petonuri bag is handmade in Lagos by skilled Nigerian artisans who pour tradition, expertise, and care into each piece. Their craftsmanship blends heritage and modern design,
               creating bags that are both luxurious and meaningful made to last, made with love.</p>
          </div>
          <div class="image-wrapper col-lg-6 mt-4 ps-5">
            <img class="h-auto" loading="lazy" src="assets/images/about/aa.jpg" alt="">
          </div>
        </div>

        <div class="mw-930 d-lg-flex align-items-lg-center ">
          <div class="image-wrapper col-lg-6 mt-4">
            <img class="h-auto" loading="lazy" src="assets/images/about/about-2.jpg" alt="">
          </div>
          <div class="content-wrapper col-lg-6 px-lg-4">
            <h3 class="mb-3 mt-3">Refined & Daring</h3>
            <p class="fs-6 mb-4" style='font-family: "Montserrat", sans-serif;
              font-optical-sizing: auto;
              font-weight: 400;
              font-style: normal;'>Each Petonuri bag is more than an accessory; it’s a quiet declaration of who you are, where you’ve come from, and the fearless beauty you carry forward.</p>
          </div>
        </div>
      </div>
    </section>


  </main>
@endsection