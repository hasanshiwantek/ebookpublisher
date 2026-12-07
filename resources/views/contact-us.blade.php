@extends('components.layout')
@section('title') {{'Contact Us'}} @endsection
@section('content')

<section class="inner-banner" style="background: url('assets/images/contact-banner.png');">
   <div class="container">
      <span class="phone-tel-img"><img src="assets/images/phone-icon.png"></span>
      <div class="inner-head">
         <h1><span>Contact</span> Best Ghostwriting Agency in USA</h1>
         <p>Your book is just one click away, all you have to do is to fill the form below and our expert will contact you where you can discuss you project. Don’t Wait, Contact Us today. 
         </p>
         <ul class="inner-banner-cta">
            <li><a href="javascript:;" class="chats">Live Chat Now <i class="fa fa-commenting" aria-hidden="true"></i>
            </a></li>
            <li><a href="javascript:;" class="popup-btn">Request a Quote <i class="fa fa-angle-double-right" aria-hidden="true"></i>
            </a></li>
         </ul>
      </div>
      <div class="col-sm-12 bnr-cl-logo">
            <div class="brandlogo-slider">
               <div><img src="assets/images/new-home-pg/banner-brands-logo-1.png"></div>
               <div><img src="assets/images/new-home-pg/banner-brands-logo-2.png"></div>
               <div><img src="assets/images/new-home-pg/banner-brands-logo-3.png"></div>
               <div><img src="assets/images/new-home-pg/banner-brands-logo-4.png"></div>
               <div><img src="assets/images/new-home-pg/banner-brands-logo-5.png"></div>
               <div><img src="assets/images/new-home-pg/banner-brands-logo-6.png"></div>
               <div><img src="assets/images/new-home-pg/banner-brands-logo-1.png"></div>
               <div><img src="assets/images/new-home-pg/banner-brands-logo-2.png"></div>
               <div><img src="assets/images/new-home-pg/banner-brands-logo-3.png"></div>
               <div><img src="assets/images/new-home-pg/banner-brands-logo-4.png"></div>
               <div><img src="assets/images/new-home-pg/banner-brands-logo-5.png"></div>
               <div><img src="assets/images/new-home-pg/banner-brands-logo-6.png"></div>
            </div>
         </div>   </div>
</section>
<!-- INNER-BANNER -->
<!-- GHOSTWRITER NEWS -->
<section class="ghostwriter-new-sec about-sec">
   <div class="container">
      
      <div class="row contact-sec">
         
         <div class="col-md-6">
            <div class="contact-img">
               <img src="assets/images/contact-img.png">
            </div>
         </div>
         <div class="col-md-6">
          <div class="contact-form">
            <h4>Contact Us</h4>
            @if ($message = Session::get('success'))
            <div class="p-4 mb-3 bg-green-400 rounded">
               <p style="font-size: 24px;" class="text-green-800 text-center">{{ $message }}</p>
            </div>
            @else
             <form action="/form-submit" method="POST" enctype="multipart/form-data">
               @csrf
                <div class="fld-input-contact">
                  <label>First Name</label>
                   <input type="text" name="name" required="" >
                </div>
                <div class="fld-input-contact">
                  <label>Your Email</label>
                   <input type="email" name="email" required="" >
                </div>
                <div class="fld-input-contact">
                  <label>Phone Number</label>
                   <input minlength="10" maxlength="12" type="text" name="phone" required="" >
                </div>
                <div class="fld-input-contact">
                  <label>Message</label>
                   <textarea name="message"  required=""></textarea>
                </div>
                <button type="submit" class="green-btn">Submit Now<i class="fa fa-arrow-right" aria-hidden="true"></i>
                  
                  <input type="hidden" id="pageurl" name="pageurl" value="<?php  
    if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')   
         $url = " https://"; else $url="http://" ; $url.=$_SERVER['HTTP_HOST']; $url.=$_SERVER['REQUEST_URI']; echo
                        $url; ?>" />

                </button>
             </form>

             @endif
          </div>
         </div>
         
      </div>

   </div>
</section>
<!-- GHOSTWRITER NEWS -->
<!-- GENRE-SEC -->


<!-- AFFORDABLE-SEC -->
<!-- ficton-cta -->

<section class="ficton-cta">
         <div class="container">
            <div class="row">
               <div class="col-md-8">
                  <div class="cta-head">
                     <h2>Become a leading book author</h2>
                     
                     <a href="tel:800-381-0814" class="telephone-link"><img src="assets/images/tele-icon.png">800-381-0814</a>
                     <ul class="inner-banner-cta">
                        <li><a href="javascript:;" class="chats">Live Chat Now <i class="fa fa-commenting" aria-hidden="true"></i>
                        </a></li>
                        <li><a href="javascript:;" class="popup-btn">Request a Quote <i class="fa fa-angle-double-right" aria-hidden="true"></i>
                        </a></li>
                     </ul>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="cta-img">
                     <img src="assets/images/cta-img.png">
                  </div>
               </div>
            </div>
         </div>
      </section>
<!-- ficton-cta -->
<!-- Testi-sec -->

<section class="portfolio-sec-new testi-new-sec">
   
   <div class="container">
      <div class="row">
         <div class="col-sm-6">
            <div class="port-txt hd-txt">
               <h2>See What Our Clients Have To Say</h2>
               <p>We value the reviews from our clients and they give us the motivation and so much to learn and grow. Here is the feedback from some of our prestige clients.</p>
               <ul class="inner-banner-cta">
                  <li><a href="javascript:;" class="chats">Live Chat Now <i class="fa fa-commenting" aria-hidden="true"></i>
            </a></li>
                  <li><a href="javascript:;" class="popup-btn">Request a Quote <i class="fa fa-angle-double-right" aria-hidden="true"></i>
                  </a></li>                  
               </ul>
            </div>
         </div>
         <div class="col-sm-6">
            <div class="new-testi-slider">
               <div>
                  <div class="testi-box">
                     <h3>Scottie <span>Wallen</span></h3>
                     <p>“After completing my book, I decided to hire someone who could edit it as I was only the writer and didn't have the expertise to edit it myself. I approached The Publishing Geeks and hired them for this job. They are the masters of their craft. I am delighted with their work!”</p>
                     <div class="testi-star-new">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                     </div>
                  </div>
               </div>
               <div>
                  <div class="testi-box">
                     <h3>Charles <span>Phillips</span></h3>
                     <p>“When it comes to revealing the storyline of a novel, an author's writing style is quite essential. This strategy is well-understood by the authors on The Publishing Geeks. I'm having a good time reading the manuscript, and it's fascinating. ” </p>
                     <div class="testi-star-new">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                     </div>
                  </div>
               </div>
               <div>
                  <div class="testi-box">
                     <h3>Edith <span>Wheeler</span></h3>
                     <p>“I wish I could have hired them last year. Their team created a stunning book video trailer, and they published the book on Amazon. I am glad to see the excellent results. Over 1500 copies sold out on Amazon in a month. I will hire them to write my next book for sure—10 out of 10. ”</p>
                     <div class="testi-star-new">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                     </div>
                  </div>
               </div>
               <div>
                  <div class="testi-box">
                     <h3>Paul <span>Bashir</span></h3>
                     <p>“Thank You to the entire team of The Publishing Geeks for producing my novella. I am outright in love with it.”</p>
                     <div class="testi-star-new">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                     </div>
                  </div>
               </div>
               <div>
                  <div class="testi-box">
                     <h3>Wendy <span>Sadler</span></h3>
                     <p>“I wanted to get someone who could edit my books on short notice, but most of them were charging a lot of money which I couldn't afford. I found The Publishing Geeks, and I instantly hired them because of their unique and attractive packages. ” </p>
                     <div class="testi-star-new">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                     </div>
                  </div>
               </div>
               <div>
                  <div class="testi-box">
                     <h3>Nathan <span>Clements</span></h3>
                     <p>“One of the specialists that can make your ideas come true. The best part of their services is the easy transfer of rights. Thanks for the overall benefits. Especially, thanks to the writers for providing such a great piece of art. ” </p>
                     <div class="testi-star-new">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                     </div>
                  </div>
               </div>

               <div>
                  <div class="testi-box">
                     <h3>Dale <span>Casas</span></h3>
                     <p>“I signed up with them and within a week. I was impressed with their past work done for the clients. Their team edited my first book and this time they have ghostwritten a book on my behalf. I have read the whole draft. It is flawless. Good job Ghost Writers Avenue! ” </p>
                     <div class="testi-star-new">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                     </div>
                  </div>
               </div>

               <div>
                  <div class="testi-box">
                     <h3>Neville <span>Swaby</span></h3>
                     <p>“I have been working with Ghost Writer publishing since October 2021 with Jonah, However since February, 2022, Adam was assigned to take over my project and i am very satisfied with Adam professionalism, routine follow up calls and texts and recommendation to make sure I understand where my projects are and to ensure my needs are covered.”</p>
                     <div class="testi-star-new">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                     </div>
                  </div>
               </div>

               <div>
                  <div class="testi-box">
                     <h3>Rosalia <span>Haas</span></h3>
                     <p>“I will give 5 stars for their customer service. I had some issues in the last two chapters and their manager kept me in the loop all the time to get the finest content that I wanted. It is a great company to work with. I will hire you people in the future too. Hire them! ”</p>
                     <div class="testi-star-new">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                     </div>
                  </div>
               </div>


               <div>
                  <div class="testi-box">
                     <h3>Zachary <span> Lynch</span></h3>
                     <p>“Ghost Writers Avenue has a dedicated writing team, no doubt. My clients loved the articles. The first impression was great with the team. I am working on a new project of blogs and articles, and I will surely sign up with you people again. 100% recommended for ghostwriting services. ”</p>
                     <div class="testi-star-new">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                     </div>
                  </div>
               </div>

               <div>
                  <div class="testi-box">
                     <h3>Jules <span>Anong</span></h3>
                     <p>“I write thriller genre usually and am known for it. I was attempting to compose a story with a horror and comedy fusion. The Publishing Geeks assistance in that regard was amazing. I requested some amendments, and my assigned author was super nice to do for me. ”</p>
                     <div class="testi-star-new">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                     </div>
                  </div>
               </div>

               <div>
                  <div class="testi-box">
                     <h3>Eoin <span>Joseph</span></h3>
                     <p>“I write romance novels but since my vacations were pre-planned, I could not complete the one I was working on. I got in touch with The Publishing Geeks and asked them to complete the novel. They came up with a perfect ending for the novel, and my readers were in love with it. You guys are the best! ”</p>
                     <div class="testi-star-new">
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                     </div>
                  </div>
               </div>


            </div>
         </div>
      </div>
   </div>
</section><!-- Testi-sec -->

@endsection