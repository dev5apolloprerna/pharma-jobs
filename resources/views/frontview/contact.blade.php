@extends('layouts.front')
@section('title', 'About Us')
@section('content')

    @include('common.alert')
    
    <style>
  /*.icon-feather-phone:before {*/
  /*  content: "\e9a7";*/
  /*  color: #164592;*/
  /*}*/

  /*.icon-material-baseline-mail-outline:before {*/
  /*  content: "\e900";*/
  /*  color: #164592;*/
  /*}*/

  /*.icon-feather-map-pin:before {*/
  /*  content: "\e98c";*/
  /*  color: #164592;*/
  /*}*/
  
  .blue:before {
      content: "\e98c";
    color: #164592;
  }
  .bluee:before {
      content: "\e9a7";
    color: #164592;
  }
  .blueee:before {
      content: "\e900";
    color: #164592;
  }
</style>

    <!-- Titlebar -->
    <div id="titlebar" class="gradient">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <!-- <h2>Contact Us</h2> -->
                    <nav id="breadcrumbs">
                        <ul>
                            <li><a href="{{ route('front.index') }}">Home</a></li>
                            <li>Contact Us</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container">
        <div class="row">
           

            <div class="col-xl-4 col-lg-4">
          <div class="utf-boxed-list-headline-item margin-bottom-35">
            <h3><i class="icon-feather-map-pin"></i> Office Address</h3>
          </div>
          <div class="utf-contact-location-info-aera margin-bottom-50">
            <div class="contact-address">
              <ul>
                <li><i class="icon-feather-phone bluee"></i> <strong>Phone:-</strong><a href="tel:+91 9898283435"> +91
                    9898283435 </a></li>
                <!-- <li><strong>Website:-</strong> <a href="">info@talentverve.com</a></li> -->
                <li><i class="icon-material-baseline-mail-outline blueee"></i> <strong>E-Mail:-</strong> <a
                    href="mailto:info@talentverve.com">info@talentverve.com</a></li>
                <li><i class="icon-feather-map-pin blue"></i> <strong>Address:-</strong><a
                    href="https://www.google.com/maps/place/Sharnam+County,+66,+SOBO+Centre+Rd,+South+Bopal,+Bopal,+Ahmedabad,+Gujarat+380057/@23.016439,72.4492297,14z/data=!3m1!4b1!4m6!3m5!1s0x395e9ba62a01cbbd:0x99223b43d2dabfe0!8m2!3d23.0164407!4d72.4698294!16s%2Fg%2F11y5j6yvxm?entry=ttu&g_ep=EgoyMDI1MDkxNy4wIKXMDSoASAFQAw%3D%3D"
                    target="_blank"> Talent Verve HR Consulting.112, Sharnam County, South
                    Bopal, Ahemedabad 380058</a></li>
              </ul>
            </div>
          </div>
        </div>
            <div class="col-xl-8 col-lg-8">
                <section id="contact" class="margin-bottom-50">
                    <div class="utf-boxed-list-headline-item margin-bottom-35">
                        <h3><i class="icon-material-outline-description"></i> Contact Form</h3>
                    </div>
                    <div class="utf-contact-form-item">

                        <form action="{{ route('front.contact_us_store') }}" method="post" autocomplete="off">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="utf-no-border">
                                        <input class="utf-with-border @error('first_name') is-invalid @enderror"
                                            name="first_name" type="text" id="firstname" placeholder="First Name"
                                            required value="{{ old('first_name') }}" />
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="utf-no-border">
                                        <input class="utf-with-border @error('last_name') is-invalid @enderror"
                                            name="last_name" type="text" id="lastname" placeholder="Last Name" required
                                            value="{{ old('last_name') }}" />
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="utf-no-border">
                                        <input class="utf-with-border @error('email') is-invalid @enderror" name="email"
                                            type="email" id="email" placeholder="Email Address" required
                                            value="{{ old('email') }}" />
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="utf-no-border">
                                        <input class="utf-with-border @error('subject') is-invalid @enderror" name="subject"
                                            type="text" id="subject" placeholder="Subject" required
                                            value="{{ old('subject') }}" />
                                        @error('subject')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div>
                                <textarea class="utf-with-border @error('message') is-invalid @enderror" name="message" cols="40" rows="3"
                                    id="comments" placeholder="Message..." required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group{{ $errors->has('captcha') ? ' has-error' : '' }}">

                                <div class="form-group mt-4 mb-4">
                                    <div class="captcha">
                                        <span>{!! captcha_img() !!}</span>
                                        <button type="button" class="btn btn-danger" class="reload" id="reload">
                                            &#x21bb;
                                        </button>
                                    </div>
                                </div>
                                <input id="captcha" type="text" class="form-control" placeholder="Enter Captcha"
                                    name="captcha" required>
                                @if ($errors->has('captcha'))
                                    <span class="help-block">
                                        <strong class="">{{ $errors->first('captcha') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="utf-centered-button margin-top-10">
                                <input type="submit" class="submit button" id="submit" value="Submit Message" />
                            </div>
                        </form>

                    </div>
                </section>
            </div>
            
             <div class="col-xl-12">
                <div class="utf-contact-location-info-aera margin-bottom-50">
                    <div id="utf-single-job-map-container-item">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d58755.201970279384!2d72.39600754477618!3d23.016423185590746!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e9ba62a01cbbd%3A0x99223b43d2dabfe0!2sSharnam%20County%2C%2066%2C%20SOBO%20Centre%20Rd%2C%20South%20Bopal%2C%20Bopal%2C%20Ahmedabad%2C%20Gujarat%20380057!5e0!3m2!1sen!2sin!4v1758531506445!5m2!1sen!2sin"
                            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection


@section('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

    <script type="text/javascript">
        $('#reload').click(function() {
            $.ajax({
                type: 'GET',
                url: 'refresh_captcha',
                success: function(data) {
                    $(".captcha span").html(data.captcha);
                }
            });
        });
    </script>
@endsection
