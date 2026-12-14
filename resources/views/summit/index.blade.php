<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>The Intellectuals Roundtable | Business Forum 2026</title>
    <style>
        :root{color-scheme:light;--ink:#172033;--accent:#a6ef76}*{box-sizing:border-box}body{margin:0;background:#f3f5f7;color:var(--ink);font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;line-height:1.6}a{color:inherit}.topbar{max-width:1100px;margin:auto;padding:20px 24px;display:flex;justify-content:space-between;gap:20px;font-weight:700}.hero{background:var(--ink);color:white;padding:64px 24px 88px}.hero-inner{max-width:1000px;margin:auto}.eyebrow{color:var(--accent);font-weight:750;letter-spacing:.16em;font-size:13px}h1{font-size:clamp(32px,6vw,64px);line-height:1.08;max-width:850px;margin:20px 0}h1 span{display:block;color:var(--accent)}.motto{font-weight:700;letter-spacing:.09em}.details{display:flex;flex-wrap:wrap;gap:12px 32px;margin-top:30px}.venue{max-width:660px}main{max-width:1000px;margin:-32px auto 64px;padding:0 20px;position:relative}.form-card{padding:clamp(22px,5vw,52px);background:white;border-radius:20px;box-shadow:0 16px 48px #17203312}h2{font-size:clamp(24px,4vw,32px);line-height:1.25;margin:0 0 12px}.intro{color:#556174;margin-bottom:32px}fieldset{border:0;border-top:1px solid #dfe4e9;margin:30px 0 0;padding:26px 0 0;min-width:0}legend{font-size:20px;font-weight:750;padding:0 12px 0 0}.grid,.choices{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 24px}.field label{display:block;font-weight:650;margin-bottom:7px}input:not([type=checkbox]):not([type=radio]),textarea{width:100%;font:inherit;padding:12px 14px;border:1px solid #b8c2ce;border-radius:8px;background:#fff;color:var(--ink)}textarea{resize:vertical}input:focus-visible,textarea:focus-visible,button:focus-visible,a:focus-visible{outline:3px solid #397ec5;outline-offset:3px}.choice{display:flex;align-items:flex-start;gap:10px;font-size:15px}.choice input{margin-top:6px;accent-color:#24543c;width:17px;height:17px;flex-shrink:0}.other{margin-top:20px}.hint{color:#556174;font-size:14px}.submit{border:0;border-radius:999px;padding:15px 26px;background:var(--ink);color:white;font:inherit;font-weight:700;cursor:pointer;margin-top:26px}.notice{padding:20px;border-radius:10px;margin-bottom:24px;background:#e5f7e8;border:1px solid #a4d1ae;overflow-wrap:anywhere}.errors{background:#fff1f1;border-color:#e4a4a4}.errors a{font-weight:650}.cta{padding:72px 24px;background:#172033;color:#fff;text-align:center}.cta-button{display:inline-block;margin-top:24px;padding:14px 22px;border-radius:999px;background:#fff;color:#172033;text-decoration:none}.cta p{max-width:740px;margin:16px auto 0}.required{color:#a62c2c}footer{text-align:center;padding:24px;font-size:14px}@media(max-width:640px){.grid,.choices{grid-template-columns:1fr}.hero{padding-top:40px}.topbar{font-size:13px}.details{display:block}.details div{margin-top:12px}}
    </style>
</head>
<body>
<header class="topbar"><a href="{{ url('/') }}">CYRA-TECH</a><span>SKIIS × CYRA-TECH LIMITED</span></header>
<section class="hero" aria-labelledby="event-title">
    <div class="hero-inner">
        <div class="eyebrow">THE INTELLECTUALS ROUNDTABLE</div>
        <h1 id="event-title">BUSINESS FORUM <span>2026</span></h1>
        <p class="motto">THINK. INNOVATE. BUILD. SOLVE. SCALE.</p>
        <p>Organised by SKIIS &amp; CYRA-TECH LIMITED</p>
        <div class="details"><div><strong>Monday, 21st December 2026</strong><br>10:00 AM – 5:00 PM</div><div class="venue"><strong>Space Hive</strong><br>The Plaza directly opposite College of Health Sciences Makurdi, Benue State.</div></div>
    </div>
</section>
<main>
    <div class="form-card" id="registration">
        <h2>Participant Registration Form</h2>
        <p class="intro">Share your interests and expertise. Fields marked <span class="required">*</span> are required.</p>
        @if(session('summit_success'))
            <div class="notice" role="status">{{ session('summit_success') }}</div>
        @endif
        @if($errors->any())
            <div class="notice errors" role="alert"><strong>Please correct the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('summit.store') }}">
            @csrf
            <fieldset>
                <legend>1. Personal Information</legend>
                <div class="grid">
                    @foreach(['full_name' => 'Full Name', 'organisation' => 'Organisation / Institution', 'designation' => 'Designation / Profession', 'phone' => 'Phone Number', 'email' => 'Email Address', 'location' => 'Location'] as $name => $label)
                        <div class="field">
                            <label for="{{ $name }}">{{ $label }} @if(in_array($name, ['full_name','phone','email','location']))<span class="required">*</span>@endif</label>
                            <input id="{{ $name }}" name="{{ $name }}" type="{{ $name === 'email' ? 'email' : ($name === 'phone' ? 'tel' : 'text') }}" value="{{ old($name) }}" maxlength="{{ $name === 'phone' ? 40 : 191 }}" autocomplete="{{ ['full_name'=>'name','organisation'=>'organization','designation'=>'organization-title','phone'=>'tel','email'=>'email','location'=>'address-level2'][$name] }}" @required(in_array($name, ['full_name','phone','email','location'])) aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}">
                        </div>
                    @endforeach
                </div>
            </fieldset>
            <fieldset>
                <legend>2. Participant Category <span class="required">*</span></legend>
                <p class="hint">Select one.</p>
                <div class="choices">@foreach($categories as $category)<label class="choice"><input type="radio" name="category" value="{{ $category }}" @checked(old('category') === $category) required><span>{{ $category }}</span></label>@endforeach</div>
                <div class="field other"><label for="category_other">Other category (if selected)</label><input id="category_other" name="category_other" value="{{ old('category_other') }}" maxlength="191"></div>
            </fieldset>
            <fieldset>
                <legend>3. Areas of Interest <span class="required">*</span></legend>
                <p class="hint">Select all that apply (at least one).</p>
                <div class="choices">@foreach($interests as $interest)<label class="choice"><input type="checkbox" name="interests[]" value="{{ $interest }}" @checked(in_array($interest, (array) old('interests', []), true))><span>{{ $interest }}</span></label>@endforeach</div>
                <div class="field other"><label for="interest_other">Other area of interest (if selected)</label><input id="interest_other" name="interest_other" value="{{ old('interest_other') }}" maxlength="191"></div>
            </fieldset>
            <fieldset>
                <legend>4. Product, Idea or Expertise to Share</legend>
                <p>Do you have a product, invention, research, business idea or solution to showcase? <span class="required">*</span></p>
                <div class="choices"><label class="choice"><input type="radio" name="has_showcase" value="1" @checked(old('has_showcase') === '1') required>Yes</label><label class="choice"><input type="radio" name="has_showcase" value="0" @checked(old('has_showcase') === '0') required>No</label></div>
                <div class="field other"><label for="showcase_description">If yes, briefly describe it</label><textarea id="showcase_description" name="showcase_description" rows="5" maxlength="5000">{{ old('showcase_description') }}</textarea></div>
            </fieldset>
            <fieldset>
                <legend>5. Participation and Declaration</legend>
                <label class="choice"><input type="checkbox" name="declaration" value="1" @checked(old('declaration')) required><span>I confirm that the information provided is accurate and that I wish to participate in the Intellectuals Roundtable Business Forum 2026. <span class="required">*</span></span></label>
            </fieldset>
            <button class="submit" type="submit">Submit Registration →</button>
        </form>
    </div>
</main>
<section class="cta">
    <h2>COME WITH YOUR IDEAS.<br>SHOWCASE YOUR INNOVATIONS.</h2>
    <p>MEET POTENTIAL PARTNERS. BUILD SOLUTIONS. CREATE BUSINESSES.</p>
    <a class="cta-button" href="#registration">Register for the forum →</a>
</section>
<footer>SKIIS &amp; CYRA-TECH LIMITED · Business Forum 2026</footer>
</body>
</html>
