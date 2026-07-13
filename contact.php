<?php 
    $page_title = "Contact NIAM — Book a Consultation | Business &amp; Real Estate Consulting, Pune";
    $meta_desc = "Contact NIAM — Nexus Investments & Asset Management Group. Book a consultation for real estate consulting, sales mandates, investor deals or business advisory. Based in Pune, working across India.";
    $schema = '
        <script type="application/ld+json">
          {
            "@context": "https://schema.org",
            "@type": "Organization",
            "@id": "https://www.niamgroup.in/#organization",
            "name": "NIAM — Nexus Investments & Asset Management Group",
            "alternateName": "NIAM",
            "url": "https://www.niamgroup.in",
            "email": "niamgroup.in@gmail.com",
            "description": "Business & real estate management and consulting group: co-living, student housing, senior living, plots & land sales, real estate sales mandates and structured investor deals.",
            "areaServed": { "@type": "Country", "name": "India" },
            "address": { "@type": "PostalAddress", "addressLocality": "Pune", "addressRegion": "Maharashtra", "addressCountry": "IN" },
            "knowsAbout": ["Real estate consulting","Asset management","Co-living","Student housing","Senior living","Plotted land development","Real estate sales mandates","Bulk pre-launch deals","Business consulting"]
          }
        </script>
      ';
      require_once(__DIR__ . '/includes/header.php');
?>
<!-- ================= PAGE HERO ================= -->
<header class="page-hero" style="padding-bottom:80px">
  <div class="hero-media">
    <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?w=1920&q=80&auto=format&fit=crop" alt="Pune cityscape" loading="eager">
  </div>
  <div class="wrap hero-content">
    <span class="eyebrow">Get In Touch</span>
    <h1>Start with a <em>conversation.</em></h1>
    <p>Tell us about the land, project, property or business. We'll come back within one business day with a starting point — and an honest read on what's possible.</p>
  </div>
</header>
<!-- ================= CONTACT ================= -->
<section class="light">
  <div class="wrap">
    <div class="contact-grid">
      <div class="c-info reveal">
        <div class="c-item">
          <span class="k">Head Office</span>
          <span class="v">NIAM — Nexus Investments &amp; Asset Management Group<br>Baner, Pune, Maharashtra</span>
        </div>
        <!-- <div class="c-item">
          <span class="k">Phone / WhatsApp</span>
          <span class="v"><a href="tel:+919000000000">+91 90000 00000</a></span>
        </div> -->
        <div class="c-item">
          <span class="k">Email</span>
          <span class="v"><a href="mailto:niamgroup.in@gmail.com">niamgroup.in@gmail.com</a></span>
        </div>
        <div class="c-item">
          <span class="k">Hours</span>
          <span class="v">Monday – Saturday, 10:00 AM – 7:00 PM IST<br>Consultations by prior appointment</span>
        </div>
        <div class="c-item">
          <span class="k">Coverage</span>
          <span class="v">Headquartered in Pune · Engagements across India</span>
        </div>
        <div class="c-item">
          <span class="k">Response Commitment</span>
          <span class="v">Every enquiry answered within one business day.</span>
        </div>
      </div>

      <div class="form reveal">
        <div id="formBody">
          <h3>Book your consultation</h3>
          <div class="f-row">
            <div class="f-group">
              <label for="fname">Full name</label>
              <input type="text" id="fname" placeholder="Your name" required>
            </div>
            <div class="f-group">
              <label for="fphone">Phone</label>
              <input type="tel" id="fphone" placeholder="+91" required>
            </div>
          </div>
          <div class="f-group">
            <label for="femail">Email</label>
            <input type="email" id="femail" placeholder="you@example.com" required>
          </div>
          <div class="f-row">
            <div class="f-group">
              <label for="finterest">I'm interested in</label>
              <select id="finterest">
                <option>Business management &amp; consulting</option>
                <option>Real estate asset management</option>
                <option>Co-living / student housing</option>
                <option>Senior living consulting</option>
                <option>Plots &amp; land sales consulting</option>
                <option>Sales mandate (for developers)</option>
                <option>Investor deals (bulk / pre-launch)</option>
                <option>Transaction / deal advisory</option>
                <option>Not sure yet — general consultation</option>
              </select>
            </div>
            <div class="f-group">
              <label for="fstage">Where are you today?</label>
              <select id="fstage">
                <option>I own land / a property</option>
                <option>I have a project to sell</option>
                <option>I have a business to grow</option>
                <option>I'm evaluating an investment</option>
                <option>Exploring — early stage</option>
              </select>
            </div>
          </div>
          <div class="f-group">
            <label for="fcity">City / location of the asset</label>
            <input type="text" id="fcity" placeholder="e.g. Pune, Nashik, Mumbai…">
          </div>
          <div class="f-group">
            <label for="fmsg">Tell us about the asset or venture (optional)</label>
            <textarea id="fmsg" rows="3" placeholder="Location, size, current status, what you're aiming for…"></textarea>
          </div>
          <button class="btn btn-brass" id="formSubmit" type="button">Request My Consultation</button>
          <p class="f-note">Your details stay with NIAM. No spam, no third parties, ever.</p>
        </div>
        <div class="f-success" id="formSuccess">
          <div class="tick">✓</div>
          <h3>Request received</h3>
          <p>Thank you. A NIAM consultant will reach out within one business day to schedule your consultation.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= COVERAGE STRIP ================= -->
<section class="pine">
  <div class="wrap center">
    <span class="eyebrow center" style="display:inline-flex">Where We Work</span>
    <h2>Based in Pune. Working all over.</h2>
    <p class="sub" style="margin:0 auto">Our home ground is Pune — engagements travel wherever the asset is.</p>
    <div class="coverage" style="justify-content:center">
      <span class="chip hq">Pune — HQ</span>
      <span class="chip">Mumbai</span>
      <span class="chip">Nashik</span>
      <span class="chip">Bengaluru</span>
      <span class="chip">Hyderabad</span>
      <span class="chip">NCR</span>
      <span class="chip">Pan-India</span>
    </div>
  </div>
</section>

<?php require_once(__DIR__ . '/includes/footer.php'); ?>
