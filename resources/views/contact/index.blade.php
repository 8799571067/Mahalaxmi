@extends('layouts.app')
@section('title','Contact Us')
@section('meta_desc','Contact Mahalaxmi Fabrication for free quotes, site visits and all welding & fabrication enquiries in Gujarat.')

@push('styles')
<style>
.contact-hero{background:linear-gradient(135deg,#1a1f2e,#0d1117);padding:3.5rem 5%;text-align:center;border-bottom:1px solid rgba(249,115,22,.15)}
.contact-grid{display:grid;grid-template-columns:1fr 1.3fr;gap:4rem;max-width:1100px;margin:0 auto;padding:4rem 5%;align-items:start}
.ci-block{display:flex;gap:1rem;align-items:flex-start;margin-bottom:2rem}
.ci-icon{width:48px;height:48px;background:rgba(249,115,22,.12);border:1px solid rgba(249,115,22,.3);border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0}
.ci-block h4{font-family:'Barlow Condensed',sans-serif;font-size:.95rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#fff}
.ci-block p{color:var(--muted);font-size:.9rem;margin-top:3px;line-height:1.6}
.ci-block a{color:var(--orange);text-decoration:none}
.ci-block a:hover{text-decoration:underline}

.map-box{background:var(--card);border:1px solid rgba(249,115,22,.2);border-radius:8px;overflow:hidden;margin-top:1.5rem}
.map-inner{width:100%;height:220px;background:linear-gradient(135deg,#1e2535,#252d40);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.75rem}
.map-inner .map-icon{font-size:2.5rem}
.map-inner p{color:var(--muted);font-size:.88rem;text-align:center}
.map-inner a{color:var(--orange);font-size:.82rem;font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:1px;text-decoration:none}
.map-inner a:hover{text-decoration:underline}

.cf{background:var(--card);border:1px solid rgba(249,115,22,.15);border-radius:8px;padding:2.5rem;position:relative;overflow:hidden}
.cf::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--orange),var(--amber))}
.cf h3{font-family:'Bebas Neue',sans-serif;font-size:2rem;letter-spacing:2px;color:#fff;margin-bottom:1.5rem}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.fg{margin-bottom:1.1rem}
.fg label{display:block;font-family:'Barlow Condensed',sans-serif;font-size:.75rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:5px}
.fg input,.fg textarea,.fg select{width:100%;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1);color:var(--light);padding:11px 13px;font-family:'Barlow',sans-serif;font-size:.95rem;border-radius:4px;outline:none;transition:border-color .2s}
.fg input:focus,.fg textarea:focus,.fg select:focus{border-color:var(--orange)}
.fg textarea{min-height:105px;resize:vertical}
.fg select option{background:var(--steel)}
.sbtn{width:100%;background:var(--orange);color:#fff;padding:14px;font-family:'Bebas Neue',sans-serif;font-size:1.15rem;letter-spacing:3px;border:none;cursor:pointer;border-radius:4px;margin-top:.5rem;transition:all .2s}
.sbtn:hover{background:#ea6b0a;transform:translateY(-2px)}
.err-list{list-style:none;margin-bottom:1rem}
.err-list li{background:rgba(239,68,68,.1);border:1px solid var(--red);color:var(--red);padding:7px 12px;border-radius:4px;font-size:.85rem;margin-bottom:.4rem}

@media(max-width:768px){
  .contact-grid{grid-template-columns:1fr;padding:2.5rem 5%}
  .frow{grid-template-columns:1fr}
}
</style>
@endpush

@section('content')

<div class="contact-hero">
  <div class="sec-tag fade-up">Reach Us</div>
  <div class="sec-title fade-up">Get In <span>Touch</span></div>
  <p class="sec-sub fade-up">Free site visits · Free quotations · Response within 24 hours</p>
</div>

<div class="contact-grid">
  {{-- LEFT: CONTACT INFO --}}
  <div>
    <div class="sec-tag fade-left">Contact Details</div>
    <div class="sec-title fade-left" style="margin-bottom:2rem">We're <span>Here</span> to Help</div>

    @if(session('success'))
    <div class="alert-success">✅ {{ session('success') }}</div>
    @endif

    <div class="ci-block fade-up">
      <div class="ci-icon">📍</div>
      <div>
        <h4>Our Address</h4>
        <p>Mahalaxmi Fabrication Works<br>Near GIDC, Naroda<br>Ahmedabad – 382330, Gujarat</p>
      </div>
    </div>
    <div class="ci-block fade-up">
      <div class="ci-icon">📞</div>
      <div>
        <h4>Phone / WhatsApp</h4>
        <p><a href="tel:+919876543210">+91 98765 43210</a><br><a href="tel:+919000012345">+91 90000 12345</a></p>
      </div>
    </div>
    <div class="ci-block fade-up">
      <div class="ci-icon">📧</div>
      <div>
        <h4>Email</h4>
        <p><a href="mailto:info@mahalaxmifab.com">info@mahalaxmifab.com</a></p>
      </div>
    </div>
    <div class="ci-block fade-up">
      <div class="ci-icon">🕐</div>
      <div>
        <h4>Working Hours</h4>
        <p>Monday – Saturday: 8:00 AM – 7:00 PM<br>Sunday: 10:00 AM – 2:00 PM</p>
      </div>
    </div>

    <div class="map-box fade-up">
      <div class="map-inner">
        <div class="map-icon">🗺️</div>
        <p><strong style="color:#fff">Near GIDC, Naroda, Ahmedabad</strong></p>
        <p>Paste your Google Maps embed code here</p>
        <a href="https://maps.google.com/?q=Naroda+GIDC+Ahmedabad" target="_blank">Open in Google Maps →</a>
      </div>
    </div>
  </div>

  {{-- RIGHT: ENQUIRY FORM --}}
  <div>
    <div class="cf fade-up">
      <h3>Send Enquiry</h3>

      @if(session('success'))
      <div class="alert-success">✅ {{ session('success') }}</div>
      @endif

      @if($errors->any())
      <ul class="err-list">
        @foreach($errors->all() as $error)
        <li>❌ {{ $error }}</li>
        @endforeach
      </ul>
      @endif

      <form method="POST" action="{{ route('contact.store') }}">
        @csrf
        <div class="frow">
          <div class="fg">
            <label>Full Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Your Full Name" required/>
          </div>
          <div class="fg">
            <label>Phone *</label>
            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+91 XXXXX XXXXX" required/>
          </div>
        </div>
        <div class="fg">
          <label>Email</label>
          <input type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com"/>
        </div>
        <div class="fg">
          <label>Service Required</label>
          <select name="service">
            <option value="">Select a service...</option>
            @foreach(['Structural Welding','Steel Fabrication','MIG / TIG Welding','Colour Coating Work','Gates & Grills','Industrial Projects','Repair & Maintenance'] as $srv)
            <option value="{{ $srv }}" {{ old('service') == $srv ? 'selected' : '' }}>{{ $srv }}</option>
            @endforeach
          </select>
        </div>
        <div class="frow">
          <div class="fg">
            <label>Project Location</label>
            <input type="text" name="location" value="{{ old('location') }}" placeholder="City / Area"/>
          </div>
          <div class="fg">
            <label>Budget Range</label>
            <select name="budget">
              <option value="">Select range...</option>
              @foreach(['Under ₹50,000','₹50,000 – ₹2 Lakh','₹2 Lakh – ₹10 Lakh','₹10 Lakh+'] as $b)
              <option value="{{ $b }}" {{ old('budget') == $b ? 'selected' : '' }}>{{ $b }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="fg">
          <label>Message / Project Details</label>
          <textarea name="message" placeholder="Describe your project requirements...">{{ old('message') }}</textarea>
        </div>
        <button type="submit" class="sbtn">Submit Enquiry →</button>
      </form>
    </div>
  </div>
</div>

<div class="cta-strip fade-up">
  <div>
    <h2>Call Us Directly</h2>
    <p>For urgent requirements — we're available 6 days a week.</p>
  </div>
  <a href="tel:+919876543210" class="btn-white">📞 +91 98765 43210</a>
</div>

<footer>
  <div class="ft-logo">Mahalaxmi <span>Fabrication</span></div>
  <p>© {{ date('Y') }} Mahalaxmi Fabrication. All rights reserved.</p>
  <p>Ahmedabad, Gujarat, India</p>
</footer>

@endsection
