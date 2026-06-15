<?php
/**
 * Front page template for RTDcom International.
 *
 * @package rtdcom
 */

get_header();
$assets = get_template_directory_uri() . '/assets';
?>

<!-- custom cursor (fine pointers only) -->
<div class="cursor-ring" id="cursorRing" aria-hidden="true"></div>
<div class="cursor-dot" id="cursorDot" aria-hidden="true"></div>

<!-- ============ TOP BAR ============ -->
<div class="topbar">
  <div class="container topbar__inner">
    <div class="topbar__left">
      <a href="tel:7143160900"><i class="fas fa-phone-alt"></i> 714-316-0900</a>
      <a href="mailto:info@rtdcom-international.com"><i class="fas fa-envelope"></i> info@rtdcom-international.com</a>
    </div>
    <div class="topbar__right">
      <span><i class="fas fa-clock"></i> Mon&ndash;Fri, 9:00am&ndash;5:00pm</span>
      <span class="topbar__pulse"><span class="dot"></span> 24/7 emergency support</span>
    </div>
  </div>
</div>

<!-- ============ HEADER ============ -->
<header class="header" id="siteHeader">
  <div class="container header__inner">
    <a class="header__logo" href="#home" aria-label="RTDcom International home">
      <img src="<?php echo esc_url( $assets . '/rtd-logo.png' ); ?>" alt="RTDcom International" />
    </a>

    <nav class="nav" aria-label="Primary">
      <ul class="nav__list">
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#work">Our Work</a></li>
        <li><a href="#plans">Plans</a></li>
        <li><a href="#insights">Insights</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>

    <div class="header__actions">
      <a class="btn btn--primary header__cta" href="#contact" data-magnetic>Free Assessment <i class="fas fa-arrow-right"></i></a>
      <button class="header__burger" id="burger" aria-label="Open menu" aria-expanded="false" aria-controls="mobileMenu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<!-- ============ MOBILE MENU ============ -->
<div class="mobile" id="mobileMenu" aria-hidden="true">
  <div class="mobile__head">
    <img src="<?php echo esc_url( $assets . '/rtd-logo.png' ); ?>" alt="RTDcom International" />
    <button class="mobile__close" id="mobileClose" aria-label="Close menu"><i class="fas fa-times"></i></button>
  </div>
  <ul class="mobile__list">
    <li><a href="#home">Home</a></li>
    <li><a href="#about">About</a></li>
    <li><a href="#services">Services</a></li>
    <li><a href="#work">Our Work</a></li>
    <li><a href="#plans">Plans</a></li>
    <li><a href="#insights">Insights</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
  <a class="btn btn--primary mobile__cta" href="#contact">Get a Free Assessment</a>
  <div class="mobile__contact">
    <a href="tel:7143160900"><i class="fas fa-phone-alt"></i> 714-316-0900</a>
    <a href="mailto:info@rtdcom-international.com"><i class="fas fa-envelope"></i> info@rtdcom-international.com</a>
  </div>
</div>
<div class="overlay" id="overlay"></div>

<!-- ============ HERO ============ -->
<section class="hero" id="home">
  <video class="hero__video" autoplay loop muted playsinline poster="" aria-hidden="true">
    <source src="<?php echo esc_url( $assets . '/hero-bg.mp4' ); ?>" type="video/mp4" />
  </video>
  <div class="hero__overlay"></div>

  <!-- ambient drifting particles -->
  <div class="hero__particles" aria-hidden="true">
    <span class="p p1"></span><span class="p p2"></span><span class="p p3"></span>
    <span class="p p4"></span><span class="p p5"></span><span class="p p6"></span>
    <span class="p p7"></span><span class="p p8"></span>
  </div>

  <div class="container hero__inner">
    <div class="hero__content">
      <span class="eyebrow eyebrow--light"><span class="status-dot"></span> Systems monitored 24/7</span>
      <h1>Your technology, handled.<br /><span class="accent">Your business, secure.</span></h1>
      <p>We run the IT, phones, surveillance and access control for businesses that cannot afford downtime, so your team can get on with the work.</p>
      <div class="hero__cta">
        <a class="btn btn--primary btn--lg" href="#contact" data-magnetic>Get a Free Assessment <i class="fas fa-arrow-right"></i></a>
        <a class="btn btn--ghost btn--lg" href="tel:7143160900" data-magnetic><i class="fas fa-phone-alt"></i> 714-316-0900</a>
      </div>
      <div class="hero__trust">
        <div class="hero__trust-item"><strong>Same-day</strong><span>emergency response</span></div>
        <div class="hero__trust-item"><strong>One provider</strong><span>for every system</span></div>
        <div class="hero__trust-item"><strong>Local team</strong><span>real people answer</span></div>
      </div>
    </div>

    <!-- orbital node cluster: the systems RTD watches, gently in motion -->
    <div class="hero__orbit" aria-hidden="true">
      <div class="orbit__core">
        <span class="orbit__core-ring"></span>
        <i class="fas fa-shield-halved"></i>
        <span class="orbit__pulse"></span>
      </div>
      <div class="orbit__ring orbit__ring--1">
        <span class="orbit__node" style="--a:0deg"><i class="fas fa-server"></i></span>
        <span class="orbit__node" style="--a:180deg"><i class="fas fa-phone-volume"></i></span>
      </div>
      <div class="orbit__ring orbit__ring--2">
        <span class="orbit__node" style="--a:60deg"><i class="fas fa-video"></i></span>
        <span class="orbit__node" style="--a:200deg"><i class="fas fa-fingerprint"></i></span>
        <span class="orbit__node" style="--a:300deg"><i class="fas fa-wifi"></i></span>
      </div>
    </div>
  </div>
</section>

<!-- ============ TRUST STRIP ============ -->
<section class="strip">
  <div class="container">
    <p class="strip__label">Built on the platforms your business already runs on</p>
    <div class="strip__track" aria-hidden="true">
      <div class="strip__set">
        <span><i class="fab fa-microsoft"></i> Microsoft 365</span>
        <span><i class="fas fa-shield-halved"></i> Fortinet</span>
        <span><i class="fab fa-cisco"></i> Cisco</span>
        <span><i class="fas fa-phone-volume"></i> RingCentral</span>
        <span><i class="fas fa-video"></i> Hikvision</span>
        <span><i class="fab fa-ubuntu"></i> Ubiquiti</span>
      </div>
      <div class="strip__set">
        <span><i class="fab fa-microsoft"></i> Microsoft 365</span>
        <span><i class="fas fa-shield-halved"></i> Fortinet</span>
        <span><i class="fab fa-cisco"></i> Cisco</span>
        <span><i class="fas fa-phone-volume"></i> RingCentral</span>
        <span><i class="fas fa-video"></i> Hikvision</span>
        <span><i class="fab fa-ubuntu"></i> Ubiquiti</span>
      </div>
    </div>
  </div>
</section>

<!-- ============ ABOUT ============ -->
<section class="about section" id="about">
  <div class="container about__grid">
    <div class="about__visual reveal">
      <div class="about__panel about__panel--stat">
        <span class="about__panel-grid" aria-hidden="true"></span>
        <span class="about__panel-glow" aria-hidden="true"></span>
        <div class="about__stat">
          <div class="about__stat-top">
            <span class="about__stat-chip"><i class="fas fa-clock-rotate-left"></i></span>
            <span class="about__stat-label">Since day one</span>
          </div>
          <div class="about__stat-num">
            <span class="orbit-ring" aria-hidden="true"></span>
            <span class="counter" data-target="15">0</span><span class="plus">+</span>
          </div>
          <p>years keeping local businesses online</p>
        </div>
        <div class="about__live"><span class="status-dot"></span> Network healthy</div>
      </div>
      <div class="about__panel about__panel--alt">
        <span class="about__alt-icon"><i class="fas fa-shield-halved"></i></span>
        <p>Every device watched, patched and backed up</p>
      </div>
    </div>

    <div class="about__content reveal">
      <span class="eyebrow"><span class="status-dot"></span> About RTDcom</span>
      <h2>One team for your IT, your phones and your security</h2>
      <p>RTDcom International is a managed services provider. We look after the technology a business depends on every day and keep it running quietly in the background. When something breaks, you call one number and a real person picks up.</p>
      <ul class="checklist checklist--stagger">
        <li><i class="fas fa-check"></i> Managed IT and helpdesk</li>
        <li><i class="fas fa-check"></i> Business phones and VoIP</li>
        <li><i class="fas fa-check"></i> Cameras and surveillance</li>
        <li><i class="fas fa-check"></i> Door and access control</li>
      </ul>
      <a class="btn btn--primary btn--sheen" href="#services" data-magnetic>See what we do <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- ============ WHY CHOOSE ============ -->
<section class="why section">
  <div class="container why__grid">
    <div class="why__left reveal">
      <span class="eyebrow"><span class="status-dot"></span> Why RTDcom</span>
      <h2>The technology decisions, off your plate</h2>
      <p>Most businesses juggle a different vendor for every system. We bring them under one roof so you spend less time chasing fixes and more time running the company.</p>

      <div class="why__item">
        <div class="why__icon"><i class="fas fa-layer-group"></i></div>
        <div>
          <h4>One provider, every system</h4>
          <p>IT, phones, cameras and access control answered by the same team, so nothing falls between the cracks.</p>
        </div>
      </div>
      <div class="why__item">
        <div class="why__icon"><i class="fas fa-headset"></i></div>
        <div>
          <h4>People, not a ticket queue</h4>
          <p>You reach a technician who knows your setup. Emergencies are covered around the clock, every day of the year.</p>
        </div>
      </div>
    </div>

    <div class="why__right reveal">
      <div class="why__card">
        <div class="why__card-row"><span class="status-dot"></span> Firewall</div>
        <div class="why__card-row"><span class="status-dot"></span> Backups</div>
        <div class="why__card-row"><span class="status-dot"></span> Cameras</div>
        <div class="why__card-row"><span class="status-dot"></span> Phones</div>
        <div class="why__card-foot">All systems reporting in</div>
      </div>
    </div>
  </div>
</section>

<!-- ============ SERVICES ============ -->
<section class="services section" id="services">
  <div class="container">
    <div class="section__head reveal">
      <span class="eyebrow"><span class="status-dot"></span> What we do</span>
      <h2>Everything your business runs on, managed for you</h2>
    </div>

    <div class="services__grid">
      <article class="svc reveal">
        <span class="svc__index">01</span>
        <div class="svc__icon"><i class="fas fa-server"></i></div>
        <h4>Managed IT</h4>
        <p>Day-to-day support, monitoring, updates and backups for your computers, servers and network.</p>
        <a class="svc__link" href="#contact">Learn more <i class="fas fa-angle-right"></i></a>
      </article>
      <article class="svc reveal">
        <span class="svc__index">02</span>
        <div class="svc__icon"><i class="fas fa-phone-volume"></i></div>
        <h4>VoIP &amp; Phones</h4>
        <p>Business phone systems that follow your team anywhere, with clear calls and simple monthly billing.</p>
        <a class="svc__link" href="#contact">Learn more <i class="fas fa-angle-right"></i></a>
      </article>
      <article class="svc reveal">
        <span class="svc__index">03</span>
        <div class="svc__icon"><i class="fas fa-video"></i></div>
        <h4>Surveillance</h4>
        <p>Cameras you can check from your phone, set up so you actually see what matters, day or night.</p>
        <a class="svc__link" href="#contact">Learn more <i class="fas fa-angle-right"></i></a>
      </article>
      <article class="svc reveal">
        <span class="svc__index">04</span>
        <div class="svc__icon"><i class="fas fa-fingerprint"></i></div>
        <h4>Access Control</h4>
        <p>Keys, fobs and door entry you manage in one place, so the right people get in and others stay out.</p>
        <a class="svc__link" href="#contact">Learn more <i class="fas fa-angle-right"></i></a>
      </article>
      <article class="svc reveal">
        <span class="svc__index">05</span>
        <div class="svc__icon"><i class="fas fa-lock"></i></div>
        <h4>Cybersecurity</h4>
        <p>Firewalls, email protection and staff training that keep your data and your customers safe.</p>
        <a class="svc__link" href="#contact">Learn more <i class="fas fa-angle-right"></i></a>
      </article>
    </div>
  </div>
</section>

<!-- ============ WORK / PORTFOLIO ============ -->
<section class="work section" id="work">
  <div class="container">
    <div class="section__head section__head--split reveal">
      <div>
        <span class="eyebrow"><span class="status-dot"></span> Our work in action</span>
        <h2>Recent deployments</h2>
      </div>
      <a class="btn btn--ghost" href="#contact" data-magnetic>Start your project <i class="fas fa-arrow-right"></i></a>
    </div>

    <div class="work__rail reveal" id="workRail">
      <article class="wp is-open" data-bg="1">
        <button class="wp__bar" aria-expanded="true">
          <span class="wp__num">01</span>
          <span class="wp__tag">Managed IT</span>
          <span class="wp__title">Office network rebuild</span>
          <span class="wp__chev"><i class="fas fa-plus"></i></span>
        </button>
        <div class="wp__panel">
          <div class="wp__panel-inner">
            <div class="wp__img wp__img--1"></div>
            <div class="wp__detail">
              <p>Replaced aging switches and cabling for a 40-person office and moved them onto a monitored network.</p>
              <div class="wp__metric"><strong>Zero</strong><span>unplanned outages since cutover</span></div>
            </div>
          </div>
        </div>
      </article>

      <article class="wp" data-bg="2">
        <button class="wp__bar" aria-expanded="false">
          <span class="wp__num">02</span>
          <span class="wp__tag">VoIP</span>
          <span class="wp__title">Multi-site phone rollout</span>
          <span class="wp__chev"><i class="fas fa-plus"></i></span>
        </button>
        <div class="wp__panel">
          <div class="wp__panel-inner">
            <div class="wp__img wp__img--2"></div>
            <div class="wp__detail">
              <p>Moved three branches off old desk phones onto one cloud system, so calls follow staff between offices.</p>
              <div class="wp__metric"><strong>3 sites</strong><span>on one number, one bill</span></div>
            </div>
          </div>
        </div>
      </article>

      <article class="wp" data-bg="3">
        <button class="wp__bar" aria-expanded="false">
          <span class="wp__num">03</span>
          <span class="wp__tag">Surveillance</span>
          <span class="wp__title">Warehouse camera system</span>
          <span class="wp__chev"><i class="fas fa-plus"></i></span>
        </button>
        <div class="wp__panel">
          <div class="wp__panel-inner">
            <div class="wp__img wp__img--3"></div>
            <div class="wp__detail">
              <p>Covered the loading bays and aisles with cameras the manager can check from a phone, day or night.</p>
              <div class="wp__metric"><strong>24 cameras</strong><span>viewable from one app</span></div>
            </div>
          </div>
        </div>
      </article>

      <article class="wp" data-bg="4">
        <button class="wp__bar" aria-expanded="false">
          <span class="wp__num">04</span>
          <span class="wp__tag">Access Control</span>
          <span class="wp__title">Door access upgrade</span>
          <span class="wp__chev"><i class="fas fa-plus"></i></span>
        </button>
        <div class="wp__panel">
          <div class="wp__panel-inner">
            <div class="wp__img wp__img--4"></div>
            <div class="wp__detail">
              <p>Swapped lost-key locks for fob entry, so the office can add or remove access in seconds when staff change.</p>
              <div class="wp__metric"><strong>No rekeying</strong><span>when someone leaves</span></div>
            </div>
          </div>
        </div>
      </article>

      <article class="wp" data-bg="5">
        <button class="wp__bar" aria-expanded="false">
          <span class="wp__num">05</span>
          <span class="wp__tag">Cybersecurity</span>
          <span class="wp__title">Firewall &amp; backup setup</span>
          <span class="wp__chev"><i class="fas fa-plus"></i></span>
        </button>
        <div class="wp__panel">
          <div class="wp__panel-inner">
            <div class="wp__img wp__img--5"></div>
            <div class="wp__detail">
              <p>Put a managed firewall and nightly offsite backups in place after a near miss with a phishing email.</p>
              <div class="wp__metric"><strong>Nightly</strong><span>offsite backups, tested monthly</span></div>
            </div>
          </div>
        </div>
      </article>

      <article class="wp" data-bg="6">
        <button class="wp__bar" aria-expanded="false">
          <span class="wp__num">06</span>
          <span class="wp__tag">Networks</span>
          <span class="wp__title">Guest Wi-Fi for retail</span>
          <span class="wp__chev"><i class="fas fa-plus"></i></span>
        </button>
        <div class="wp__panel">
          <div class="wp__panel-inner">
            <div class="wp__img wp__img--6"></div>
            <div class="wp__detail">
              <p>Split staff and customer traffic onto separate networks so the till stays fast when the shop is busy.</p>
              <div class="wp__metric"><strong>Two networks</strong><span>guest traffic kept apart</span></div>
            </div>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ============ PLANS ============ -->
<section class="plans section" id="plans">
  <div class="container">
    <div class="section__head reveal">
      <span class="eyebrow"><span class="status-dot"></span> Support plans</span>
      <h2>Simple monthly support, no surprises</h2>
      <div class="plans__toggle" role="tablist" aria-label="Billing period">
        <button class="is-active" id="tab-monthly" role="tab" aria-selected="true" data-period="monthly">Monthly</button>
        <button id="tab-annual" role="tab" aria-selected="false" data-period="annual">Annual</button>
      </div>
    </div>

    <div class="plans__grid">
      <article class="plan reveal">
        <h3>Essential</h3>
        <p class="plan__for">For small offices getting organised</p>
        <div class="plan__price"><span class="amount" data-monthly="199" data-annual="1990">$199</span><span class="per" data-monthly="/mo" data-annual="/yr">/mo</span></div>
        <ul>
          <li><i class="fas fa-check"></i> Helpdesk during business hours</li>
          <li><i class="fas fa-check"></i> Monitoring &amp; updates</li>
          <li><i class="fas fa-check"></i> Nightly backups</li>
        </ul>
        <a class="btn btn--ghost btn--block" href="#contact" data-magnetic>Get started</a>
      </article>

      <article class="plan plan--featured reveal">
        <span class="plan__badge">Most chosen</span>
        <h3>Managed</h3>
        <p class="plan__for">For teams that depend on uptime</p>
        <div class="plan__price"><span class="amount" data-monthly="399" data-annual="3990">$399</span><span class="per" data-monthly="/mo" data-annual="/yr">/mo</span></div>
        <ul>
          <li><i class="fas fa-check"></i> Everything in Essential</li>
          <li><i class="fas fa-check"></i> 24/7 emergency response</li>
          <li><i class="fas fa-check"></i> Managed firewall &amp; security</li>
          <li><i class="fas fa-check"></i> VoIP phone support</li>
        </ul>
        <a class="btn btn--primary btn--block" href="#contact" data-magnetic>Get started</a>
      </article>

      <article class="plan reveal">
        <h3>Complete</h3>
        <p class="plan__for">For multi-site and higher security needs</p>
        <div class="plan__price"><span class="amount" data-monthly="699" data-annual="6990">$699</span><span class="per" data-monthly="/mo" data-annual="/yr">/mo</span></div>
        <ul>
          <li><i class="fas fa-check"></i> Everything in Managed</li>
          <li><i class="fas fa-check"></i> Surveillance &amp; access control</li>
          <li><i class="fas fa-check"></i> Dedicated account engineer</li>
        </ul>
        <a class="btn btn--ghost btn--block" href="#contact" data-magnetic>Get started</a>
      </article>
    </div>
    <p class="plans__note">Not sure which fits? Book a free assessment and we will recommend the right level.</p>
  </div>
</section>

<!-- ============ PROCESS ============ -->
<section class="process section">
  <div class="container process__grid">
    <div class="process__head reveal">
      <span class="eyebrow"><span class="status-dot"></span> How onboarding works</span>
      <h2>From first call to fully monitored</h2>
      <p>Getting started is straightforward. We learn your setup, put the right systems in place, then keep watch so problems get caught before you notice them.</p>
      <div class="process__counter">
        <span class="counter" data-target="500">0</span><span class="plus">+</span>
        <span>systems under management</span>
      </div>
    </div>
    <ol class="process__steps reveal">
      <li>
        <span class="process__num">01</span>
        <div><h4>Assess</h4><p>We review your current IT, phones and security and find the gaps that put you at risk.</p></div>
      </li>
      <li>
        <span class="process__num">02</span>
        <div><h4>Implement</h4><p>We put the right tools in place and tidy up what is already there, with no disruption to your day.</p></div>
      </li>
      <li>
        <span class="process__num">03</span>
        <div><h4>Monitor</h4><p>We watch your systems around the clock and step in the moment something needs attention.</p></div>
      </li>
    </ol>
  </div>
</section>

<!-- ============ TESTIMONIAL ============ -->
<section class="quote section">
  <div class="container quote__grid">
    <div class="quote__left reveal">
      <span class="eyebrow"><span class="status-dot"></span> Client stories</span>
      <h2>Businesses that stopped worrying about IT</h2>
      <a class="btn btn--primary" href="#contact" data-magnetic>Talk to us <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="quote__right reveal">
      <div class="quote__slider" id="quoteSlider">
        <figure class="quote__slide is-active">
          <div class="quote__stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
          <blockquote>Our office used to lose half a morning whenever the system went down. Since RTDcom took over, it just does not happen. When we do call, someone who knows our setup answers.</blockquote>
          <figcaption><strong>Marisol Reyes</strong><span>Office Manager, Anaheim</span></figcaption>
        </figure>
        <figure class="quote__slide">
          <div class="quote__stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
          <blockquote>They handle our phones, our cameras and our network, so I have one number to call instead of four. That alone has been worth it.</blockquote>
          <figcaption><strong>David Okafor</strong><span>Owner, Orange County</span></figcaption>
        </figure>
      </div>
      <div class="quote__nav">
        <button id="quotePrev" aria-label="Previous testimonial"><i class="fas fa-arrow-left"></i></button>
        <button id="quoteNext" aria-label="Next testimonial"><i class="fas fa-arrow-right"></i></button>
      </div>
    </div>
  </div>
</section>

<!-- ============ INSIGHTS / BLOG ============ -->
<section class="insights section" id="insights">
  <div class="container">
    <div class="section__head reveal">
      <span class="eyebrow"><span class="status-dot"></span> Insights</span>
      <h2>Plain-English advice for business owners</h2>
    </div>
    <div class="insights__grid">
      <!-- featured -->
      <article class="post post--feature reveal">
        <a class="post__link" href="#" aria-label="Read: Five signs your office network is holding you back"></a>
        <div class="post__img post__img--1">
          <span class="post__date">10 <small>Mar</small></span>
          <span class="post__cat">Networks</span>
        </div>
        <div class="post__body">
          <span class="post__meta"><i class="far fa-user"></i> RTDcom team <span class="post__dot"></span> 4 min read</span>
          <h4><a href="#">Five signs your office network is holding you back</a></h4>
          <p class="post__excerpt">Slow mornings and dropped connections are rarely just bad luck. Here is what they usually point to.</p>
          <span class="post__read">Read more <i class="fas fa-arrow-right"></i></span>
        </div>
      </article>

      <!-- compact stack -->
      <div class="insights__stack">
        <article class="post post--row reveal">
          <a class="post__link" href="#" aria-label="Read: What a phishing email actually looks like in 2024"></a>
          <div class="post__img post__img--2"><span class="post__date">12 <small>Mar</small></span></div>
          <div class="post__body">
            <span class="post__meta"><i class="far fa-shield-halved"></i> Security <span class="post__dot"></span> 3 min read</span>
            <h4><a href="#">What a phishing email actually looks like in 2024</a></h4>
            <span class="post__read">Read more <i class="fas fa-arrow-right"></i></span>
          </div>
        </article>
        <article class="post post--row reveal">
          <a class="post__link" href="#" aria-label="Read: Moving your office phones to VoIP without the headache"></a>
          <div class="post__img post__img--3"><span class="post__date">13 <small>Mar</small></span></div>
          <div class="post__body">
            <span class="post__meta"><i class="fas fa-phone-volume"></i> VoIP <span class="post__dot"></span> 5 min read</span>
            <h4><a href="#">Moving your office phones to VoIP without the headache</a></h4>
            <span class="post__read">Read more <i class="fas fa-arrow-right"></i></span>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- ============ NEWSLETTER ============ -->
<section class="news" id="contact">
  <span class="news__pattern" aria-hidden="true"></span>
  <span class="news__glow news__glow--1" aria-hidden="true"></span>
  <span class="news__glow news__glow--2" aria-hidden="true"></span>
  <span class="news__shape news__shape--1" aria-hidden="true"></span>
  <span class="news__shape news__shape--2" aria-hidden="true"></span>
  <div class="container news__inner reveal">
    <div class="news__copy">
      <span class="news__eyebrow"><i class="fas fa-paper-plane"></i> Newsletter</span>
      <h3>Sign up to hear about specials, sales and events</h3>
      <p>Occasional updates from RTDcom International. No spam, and you can unsubscribe any time.</p>
    </div>
    <form class="news__form" id="newsForm" novalidate>
      <label class="visually-hidden" for="newsEmail">Email address</label>
      <span class="news__field">
        <i class="fas fa-envelope"></i>
        <input type="email" id="newsEmail" name="email" placeholder="Enter your email" autocomplete="email" required />
      </span>
      <button class="btn news__btn" type="submit">Sign up <i class="fas fa-arrow-right"></i></button>
    </form>
    <p class="news__msg" id="newsMsg" role="status" aria-live="polite"></p>
  </div>
</section>

<!-- ============ FOOTER ============ -->
<footer class="footer">
  <div class="container footer__grid">
    <div class="footer__col">
      <img class="footer__logo" src="<?php echo esc_url( $assets . '/rtd-logo.png' ); ?>" alt="RTDcom International" />
      <p>Managed IT, phones and security for businesses that cannot afford downtime.</p>
      <div class="footer__contact">
        <a href="tel:7143160900"><i class="fas fa-phone-alt"></i> 714-316-0900</a>
        <a href="mailto:info@rtdcom-international.com"><i class="fas fa-envelope"></i> info@rtdcom-international.com</a>
      </div>
    </div>
    <div class="footer__col">
      <h4>Company</h4>
      <ul>
        <li><a href="#about">About us</a></li>
        <li><a href="#work">Our work</a></li>
        <li><a href="#plans">Support plans</a></li>
        <li><a href="#insights">Insights</a></li>
      </ul>
    </div>
    <div class="footer__col">
      <h4>Services</h4>
      <ul>
        <li><a href="#services">Managed IT</a></li>
        <li><a href="#services">VoIP &amp; phones</a></li>
        <li><a href="#services">Surveillance</a></li>
        <li><a href="#services">Access control</a></li>
      </ul>
    </div>
    <div class="footer__col">
      <h4>Hours</h4>
      <ul class="footer__hours">
        <li>Mon&ndash;Fri <span>9:00am &ndash; 5:00pm</span></li>
        <li>Sat&ndash;Sun <span>Closed</span></li>
        <li class="footer__emerg"><span class="status-dot"></span> Emergency support 24/7</li>
      </ul>
      <div class="footer__social">
        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>
  </div>
  <div class="footer__bar">
    <div class="container footer__bar-inner">
      <p>&copy; 2024 RTDcom International. All rights reserved.</p>
      <div class="footer__links"><a href="#">Privacy Policy</a><a href="#contact">Contact</a></div>
    </div>
  </div>
</footer>

<button class="totop" id="toTop" aria-label="Back to top"><i class="fas fa-arrow-up"></i></button>

<?php
get_footer();