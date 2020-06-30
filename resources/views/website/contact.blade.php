@extends('website.template.layout')

@section('content')
  <!-- ##### Breadcrumb Area Start ##### -->
  {{-- <section class="breadcrumb-area bg-img bg-overlay" style="background-image: {{ asset('website/mag/img/bg-img/40.jpg') }} ">
      <div class="container h-100">
          <div class="row h-100 align-items-center">
              <div class="col-12">
                  <div class="breadcrumb-content">
                      <h2>Contact Us</h2>
                  </div>
              </div>
          </div>
      </div>
  </section> --}}
  <!-- ##### Breadcrumb Area End ##### -->

  <!-- ##### Breadcrumb Area Start ##### -->
  <div class="mag-breadcrumb py-5">
      <div class="container">
          <div class="row">
              <div class="col-12">
                  <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                          <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
                          <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                      </ol>
                  </nav>
              </div>
          </div>
      </div>
  </div>
  <!-- ##### Breadcrumb Area End ##### -->

  <!-- ##### Contact Area Start ##### -->
  <section class="contact-area">
      <div class="container">
          <div class="row justify-content-center">
              <div class="col-12 col-xl-8">
                  <div class="contact-content-area bg-white mb-30 p-30 box-shadow">
                      <!-- Google Maps -->
                      <div class="map-area mb-30">
                          <iframe src="https://www.google.com/maps/d/u/0/embed?mid=1MmI62CCMx_H9r1ls3BpwAJQ3NjMm4Hm2" allowfullscreen></iframe>
                      </div>

                      <!-- Section Title -->
                      <div class="section-heading">
                          <h5>Contact Info</h5>
                      </div>

                      <div class="contact-information mb-30">
                          <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla consectetur mauris id scelerisque eleifend. Nunc vestibulum cursus quam at scelerisque. Aliquam quis varius orci, vel tincidunt est. Proin ac tincidunti, atmots interdum erat. Maecenas neque lorem, aliquet in tempus non, efficitur ac neque.</p>

                          <!-- Single Contact Info -->
                          <div class="single-contact-info d-flex align-items-center">
                              <div class="icon mr-15">
                                  <i class="fa fa-map-marker" aria-hidden="true"></i>
                              </div>
                              <div class="text">
                                  <p>Alamat</p>
                                  @foreach ($settings as $setting)
                                  <h6>{{ $setting->alamat }}</h6>
                                  @endforeach
                              </div>
                          </div>

                          <!-- Single Contact Info -->
                          <div class="single-contact-info d-flex align-items-center">
                              <div class="icon mr-15">
                                  <i class="fa fa-envelope" aria-hidden="true"></i>
                              </div>
                              <div class="text">
                                  <p>Email</p>
                                  <h6>admin@rsiasayangibu.com</h6>
                              </div>
                          </div>

                          <!-- Single Contact Info -->
                          <div class="single-contact-info d-flex align-items-center">
                              <div class="icon mr-15">
                                  <i class="fa fa-phone" aria-hidden="true"></i>
                              </div>
                              <div class="text">
                                  <p>Phone</p>
                                  <h6>{{ $setting->telp }}</h6>
                              </div>
                          </div>
                      </div>

                      <!-- Section Title -->
                      <div class="section-heading">
                          <h5>GET IN TOUCH</h5>
                      </div>

                      <!-- Contact Form Area -->
                      <div class="contact-form-area">
                          {!! Form::open(['route' => 'contact.submit']) !!}
                              <div class="row">
                                  <div class="col-lg-6">
                                      <div class="form-group">
                                          <input type="text" name="name" class="form-control" id="name" placeholder="Name">
                                      </div>
                                  </div>
                                  <div class="col-lg-6">
                                    <div class="form-group">
                                      <input type="tel" name="tel" class="form-control" id="phone" placeholder="Phone Number">
                                    </div>
                                  </div>
                                  <div class="col-lg-12">
                                      <div class="form-group">
                                          <input type="email" name="email" class="form-control" id="email" placeholder="E-mail">
                                      </div>
                                  </div>
                                  <div class="col-12">
                                      <div class="form-group">
                                          <textarea name="message" class="form-control" id="message" cols="30" rows="10" placeholder="Message"></textarea>
                                      </div>
                                  </div>
                                  <div class="col-12">
                                      <button class="btn mag-btn mt-30" id="sendMessageButton" type="submit">Send</button>
                                  </div>
                              </div>
                          {!! Form::close() !!}
                      </div>
                  </div>
              </div>

              <div class="col-12 col-md-6 col-lg-5 col-xl-4">
                  <div class="sidebar-area bg-white mb-30 box-shadow">
                      <!-- Sidebar Widget -->
                      <div class="single-sidebar-widget p-30">
                          <!-- Social Followers Info -->
                          <div class="social-followers-info">
                              <!-- Facebook -->
                              <a href="#" class="facebook-fans"><i class="fa fa-facebook"></i> 4,360 <span>Fans</span></a>
                              <!-- Twitter -->
                              <a href="#" class="twitter-followers"><i class="fa fa-twitter"></i> 3,280 <span>Followers</span></a>
                              <!-- YouTube -->
                              <a href="#" class="youtube-subscribers"><i class="fa fa-youtube"></i> 1250 <span>Subscribers</span></a>
                              <!-- Google -->
                              <a href="#" class="google-followers"><i class="fa fa-google-plus"></i> 4,230 <span>Followers</span></a>
                          </div>
                      </div>

                      <!-- Sidebar Widget -->
                      <div class="single-sidebar-widget p-30">
                          <!-- Section Title -->
                          <div class="section-heading">
                              <h5>Categories</h5>
                          </div>

                          <!-- Catagory Widget -->
                          <ul class="catagory-widgets">
                              <li><a href="#"><span><i class="fa fa-angle-double-right" aria-hidden="true"></i> Life Style</span> <span>35</span></a></li>
                              <li><a href="#"><span><i class="fa fa-angle-double-right" aria-hidden="true"></i> Travel</span> <span>30</span></a></li>
                              <li><a href="#"><span><i class="fa fa-angle-double-right" aria-hidden="true"></i> Foods</span> <span>13</span></a></li>
                              <li><a href="#"><span><i class="fa fa-angle-double-right" aria-hidden="true"></i> Game</span> <span>06</span></a></li>
                              <li><a href="#"><span><i class="fa fa-angle-double-right" aria-hidden="true"></i> Sports</span> <span>28</span></a></li>
                              <li><a href="#"><span><i class="fa fa-angle-double-right" aria-hidden="true"></i> Football</span> <span>08</span></a></li>
                              <li><a href="#"><span><i class="fa fa-angle-double-right" aria-hidden="true"></i> TV Show</span> <span>13</span></a></li>
                          </ul>
                      </div>

                      <!-- Sidebar Widget -->
                      <div class="single-sidebar-widget">
                          <a href="#" class="add-img"><img src="img/bg-img/add2.png" alt=""></a>
                      </div>

                      <!-- Sidebar Widget -->
                      <div class="single-sidebar-widget p-30">
                          <!-- Section Title -->
                          <div class="section-heading">
                              <h5>Newsletter</h5>
                          </div>

                          <div class="newsletter-form">
                              <p>Subscribe our newsletter gor get notification about new updates, information discount, etc.</p>
                              <form action="#" method="get">
                                  <input type="search" name="widget-search" placeholder="Enter your email">
                                  <button type="submit" class="btn mag-btn w-100">Subscribe</button>
                              </form>
                          </div>

                      </div>
                  </div>
              </div>
          </div>
      </div>
  </section>
  <!-- ##### Contact Area End ##### -->
@endsection
