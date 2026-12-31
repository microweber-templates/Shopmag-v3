@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Outfit:300,400,500,600&display=swap">
<style>
    body.Shopmag .navigation-holder,
    body.Shopmag .footer-background { display: none !important; }
    .mag-page { background: #fff; color: #2b2b2b; font-family: Outfit, "Segoe UI", sans-serif; }
    .mag-page h1, .mag-page h2, .mag-page h3, .mag-page p, .mag-page a, .mag-page button, .mag-page input, .mag-page li, .mag-page span, .mag-page label { font-family: Outfit, "Segoe UI", sans-serif; }
    .mag-page h1, .mag-page h2, .mag-page h3, .mag-page p { color: #2b2b2b; }
    .mag-page a { color: #3a3a3a; text-decoration: none; }
    .mag-wrap { width: min(1180px, calc(100% - 48px)); margin: 0 auto; }
    .mag-header { background: #fff; border-bottom: 1px solid #eee; }
    .mag-bar { display: flex; align-items: center; justify-content: space-between; gap: 24px; min-height: 74px; }
    .mag-page a.mag-wordmark { color: #2a2a2a; font-size: 28px; font-weight: 500; letter-spacing: -0.03em; }
    .mag-nav { display: flex; align-items: center; gap: 28px; list-style: none; margin: 0; padding: 0; }
    .mag-nav a { color: #4a4a4a; font-size: 15px; }
    .mag-chev { font-size: 10px; margin-left: 4px; }
    .mag-tools { display: flex; align-items: center; gap: 14px; }
    .mag-page a.mag-login { background: #2b2b2b; color: #fff; font-size: 13px; padding: 8px 14px; }
    .mag-page a.mag-cart { color: #2b2b2b; display: inline-flex; }
    .mag-hero { position: relative; min-height: 560px; background: #ececec center / cover no-repeat; }
    .mag-hero-copy { position: absolute; left: 0; top: 50%; width: 62%; transform: translateY(-50%); text-align: center; }
    .mag-hero h1 { margin: 0 0 8px; font-size: 42px; font-weight: 500; color: #2b2b2b; }
    .mag-hero p { margin: 0 0 22px; color: #6b6b6b; font-size: 16px; }
    .mag-page a.mag-see { display: inline-block; background: #fff; color: #333; border: 1px solid #d7d7d7; padding: 8px 18px; font-size: 14px; }
    .mag-collections { padding: 28px 0 10px; }
    .mag-coll-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 16px; }
    .mag-card { position: relative; display: block; background: #f4f4f4; overflow: hidden; }
    .mag-card img { width: 100%; height: 460px; object-fit: cover; display: block; }
    .mag-page a.mag-card span { position: absolute; left: 50%; bottom: 28px; transform: translateX(-50%); background: #fff; color: #222; padding: 10px 16px; font-size: 14px; white-space: nowrap; }
    .mag-catalog { padding: 54px 0 20px; text-align: center; }
    .mag-catalog h2 { margin: 0 0 8px; font-size: 28px; font-weight: 500; color: #2b2b2b; }
    .mag-page p.mag-lede { margin: 0 0 28px; color: #8a8a8a; font-size: 14px; }
    .mag-page p.mag-count { margin: 0 0 18px; text-align: left; color: #9a9a9a; font-size: 13px; }
    .mag-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 36px 22px; text-align: left; }
    .mag-product img { width: 100%; aspect-ratio: 1 / 1.05; object-fit: cover; background: #f3f3f3; display: block; }
    .mag-product h3 { margin: 12px 0 0; font-size: 15px; font-weight: 400; color: #3a3a3a; }
    .mag-page p.mag-kind { margin: 1px 0 4px; font-size: 13px; font-weight: 600; color: #2b2b2b; }
    .mag-page p.mag-price { margin: 0; color: #6a6a6a; font-size: 14px; }
    .mag-page p.mag-price s { color: #9a9a9a; text-decoration: line-through; margin-right: 8px; }
    .mag-footer { background: #f6f6f6; margin-top: 70px; padding: 54px 0 28px; }
    .mag-foot-grid { display: grid; grid-template-columns: 0.7fr 0.7fr 1fr 1.6fr; gap: 28px; }
    .mag-footer h3 { margin: 0 0 16px; font-size: 16px; font-weight: 500; color: #2b2b2b; }
    .mag-footer ul { list-style: none; margin: 0; padding: 0; }
    .mag-footer li { margin: 0 0 8px; }
    .mag-footer a { color: #6d6d6d; font-size: 14px; }
    .mag-page p.mag-ship { margin: 0 0 14px; color: #8a8a8a; font-size: 13px; }
    .mag-socials { display: flex; gap: 10px; }
    .mag-page a.mag-soc { width: 34px; height: 34px; border: 1px solid #ddd; border-radius: 50%; color: #777; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; background: #fff; }
    .mag-page p.mag-offer { margin: 0 0 16px; color: #8a8a8a; font-size: 14px; max-width: 360px; }
    .mag-signup { display: flex; max-width: 420px; }
    .mag-signup input { flex: 1; border: 1px solid #ddd; background: #fff; padding: 12px 14px; font-size: 14px; color: #333; }
    .mag-page button.mag-sub { background: #1c1c1c; color: #fff; border: 0; padding: 0 18px; font-size: 12px; letter-spacing: 0.06em; cursor: pointer; }
    .mag-legal { display: flex; justify-content: space-between; gap: 16px; margin-top: 36px; padding-top: 16px; border-top: 1px solid #e6e6e6; font-size: 13px; }
    .mag-legal-links { display: flex; gap: 16px; }
    .mag-page .mag-legal a { color: #8a8a8a; }
    @media (max-width: 900px) {
        .mag-wrap { width: min(1180px, calc(100% - 20px)); }
        .mag-bar { flex-wrap: nowrap; gap: 8px; min-height: 52px; padding: 0; }
        .mag-page a.mag-wordmark { font-size: 16px; flex: 0 0 auto; }
        .mag-nav { gap: 6px; flex-wrap: nowrap; }
        .mag-nav a { font-size: 11px; white-space: nowrap; }
        .mag-tools { gap: 6px; flex: 0 0 auto; }
        .mag-page a.mag-login { font-size: 11px; padding: 5px 7px; }
        .mag-hero {
            min-height: 680px;
            background-color: #ececec;
            background-repeat: no-repeat;
            background-position: right bottom;
            background-size: auto 420px;
        }
        .mag-hero-copy {
            position: relative;
            top: auto;
            width: 100%;
            transform: none;
            padding: 48px 12px 24px;
            background: #ececec;
        }
        .mag-coll-grid, .mag-grid, .mag-foot-grid { grid-template-columns: 1fr; }
        .mag-card img { height: 320px; }
    }
</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
<div class="mag-page">
    <header class="mag-header">
        <div class="mag-wrap mag-bar">
            <a class="mag-wordmark" href="{{ site_url() }}">Shopmag</a>
            <ul class="mag-nav">
                <li><a href="{{ site_url() }}">Home</a></li>
                <li><a href="{{ site_url() }}shop">Shop<span class="mag-chev">▾</span></a></li>
                <li><a href="{{ site_url() }}about-us">About us</a></li>
                <li><a href="{{ site_url() }}contact-us">Contact Us</a></li>
            </ul>
            <div class="mag-tools">
                <a class="mag-login" href="{{ site_url() }}login">Log in</a>
                <a class="mag-cart" href="{{ site_url() }}shop" aria-label="Cart">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 7h15l-1.5 9h-12L5 4H2" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><circle cx="9" cy="20" r="1.3" fill="currentColor"/><circle cx="18" cy="20" r="1.3" fill="currentColor"/></svg>
                </a>
            </div>
        </div>
    </header>

    <section class="mag-hero" style="background-image: url('{{ template_asset('img/catalog/hero.jpg') }}');">
        <div class="mag-hero-copy">
            <h1>My Slider</h1>
            <p>Your slogan here</p>
            <a class="mag-see" href="{{ site_url() }}shop">See more</a>
        </div>
    </section>

    <section class="mag-collections">
        <div class="mag-wrap mag-coll-grid">
            <a class="mag-card" href="{{ site_url() }}shop">
                <img src="{{ template_asset('img/catalog/arrivals.jpg') }}" alt="New Arrivals">
                <span>New Arrivals</span>
            </a>
            <a class="mag-card" href="{{ site_url() }}shop">
                <img src="{{ template_asset('img/catalog/women-collection.jpg') }}" alt="Women Collection">
                <span>Women Collection</span>
            </a>
            <a class="mag-card" href="{{ site_url() }}shop">
                <img src="{{ template_asset('img/catalog/men-collection.jpg') }}" alt="Men Collection">
                <span>Men Collection</span>
            </a>
        </div>
    </section>

    <section class="mag-catalog">
        <div class="mag-wrap">
            <h2>Shop the latest arrivals</h2>
            <p class="mag-lede">Fresh styles added every week &mdash; discover our newest pieces for men and women.</p>
            <p class="mag-count">Displaying 10 of 10 result(s).</p>
            <div class="mag-grid">
                <article class="mag-product">
                    <img src="{{ template_asset('img/catalog/men-shirt.jpg') }}" alt="Men Shirt">
                    <h3>Men Shirt</h3>
                    <p class="mag-kind">Men Shirt</p>
                    <p class="mag-price"><s>$180.00</s> $200.00</p>
                </article>
                <article class="mag-product">
                    <img src="{{ template_asset('img/catalog/men-shirt-blue.jpg') }}" alt="Men shirt blue">
                    <h3>Men shirt blue</h3>
                    <p class="mag-kind">Men Shirt Blue</p>
                    <p class="mag-price">$ 15.99</p>
                </article>
                <article class="mag-product">
                    <img src="{{ template_asset('img/catalog/men-white-shoe.jpg') }}" alt="Men white shoe">
                    <h3>Men white shoe</h3>
                    <p class="mag-kind">Men Shoe White</p>
                    <p class="mag-price">$ 89.89</p>
                </article>
                <article class="mag-product">
                    <img src="{{ template_asset('img/catalog/men-tshirt.jpg') }}" alt="Men T-shirt">
                    <h3>Men T-shirt</h3>
                    <p class="mag-kind">Men T-Shirt</p>
                    <p class="mag-price">$ 45.99</p>
                </article>
                <article class="mag-product">
                    <img src="{{ template_asset('img/catalog/women-clothe.jpg') }}" alt="Women clothe">
                    <h3>Women clothe</h3>
                    <p class="mag-kind">Women Clothe Clothes</p>
                    <p class="mag-price">$ 56.99</p>
                </article>
                <article class="mag-product">
                    <img src="{{ template_asset('img/catalog/women-jacket.jpg') }}" alt="Women Jacket">
                    <h3>Women Jacket</h3>
                    <p class="mag-kind">Women Jacket</p>
                    <p class="mag-price">$ 89.00</p>
                </article>
                <article class="mag-product">
                    <img src="{{ template_asset('img/catalog/women-winter.jpg') }}" alt="Women winter jacket">
                    <h3>Women winter jacket</h3>
                    <p class="mag-kind">Women Jacket Winter</p>
                    <p class="mag-price">$ 130.89</p>
                </article>
                <article class="mag-product">
                    <img src="{{ template_asset('img/catalog/women-shoe.jpg') }}" alt="Women shoe">
                    <h3>Women shoe</h3>
                    <p class="mag-kind">Women Shoe</p>
                    <p class="mag-price">$ 89.99</p>
                </article>
                <article class="mag-product">
                    <img src="{{ template_asset('img/catalog/women-new-shoe.jpg') }}" alt="women new shoe">
                    <h3>women new shoe</h3>
                    <p class="mag-kind">Women New Shoe</p>
                    <p class="mag-price">$ 190.00</p>
                </article>
                <article class="mag-product">
                    <img src="{{ template_asset('img/catalog/women-bag.jpg') }}" alt="Women Bag">
                    <h3>Women Bag</h3>
                    <p class="mag-kind">Women Bag New</p>
                    <p class="mag-price"><s>$1,050.00</s> $1,190.50</p>
                </article>
            </div>
        </div>
    </section>

    <footer class="mag-footer">
        <div class="mag-wrap">
            <div class="mag-foot-grid">
                <div>
                    <h3>Company</h3>
                    <ul>
                        <li><a href="{{ site_url() }}privacy-policy">Privacy Policy</a></li>
                        <li><a href="{{ site_url() }}terms-of-use">Terms &amp; conditions</a></li>
                        <li><a href="{{ site_url() }}delivery-and-returns">Delivery And Returns</a></li>
                        <li><a href="{{ site_url() }}shipping-information">Shipping Information</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Help</h3>
                    <ul>
                        <li><a href="{{ site_url() }}privacy-policy">Privacy Policy</a></li>
                        <li><a href="{{ site_url() }}terms-of-use">Terms &amp; conditions</a></li>
                        <li><a href="{{ site_url() }}delivery-and-returns">Delivery And Returns</a></li>
                        <li><a href="{{ site_url() }}shipping-information">Shipping Information</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Follow Us</h3>
                    <p class="mag-ship">And get Free Shipping on all your orders!</p>
                    <div class="mag-socials">
                        <a class="mag-soc" href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path fill="currentColor" d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"/></svg></a>
                        <a class="mag-soc" href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path fill="currentColor" d="M20 7.4c-.6.3-1.2.4-1.9.5.7-.4 1.2-1 1.4-1.8-.6.4-1.3.7-2.1.8A3.2 3.2 0 0 0 12 9.3c0 .3 0 .5.1.7-2.7-.1-5.1-1.4-6.7-3.4-.3.5-.4 1-.4 1.6 0 1.1.6 2.1 1.4 2.7-.5 0-1-.2-1.5-.4v.1c0 1.6 1.1 2.9 2.6 3.2-.3.1-.6.1-.9.1-.2 0-.4 0-.6-.1.4 1.3 1.6 2.2 3 2.3A6.5 6.5 0 0 1 4 17.6 9.1 9.1 0 0 0 9 19c6 0 9.3-5 9.3-9.3v-.4c.6-.5 1.2-1.1 1.7-1.9z"/></svg></a>
                        <a class="mag-soc" href="https://pinterest.com/" aria-label="Pinterest"><svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path fill="currentColor" d="M12 3a9 9 0 0 0-3.3 17.4c-.1-.7-.2-1.8 0-2.6l1.5-6.3s-.4-.7-.4-1.8c0-1.7 1-3 2.2-3 1 0 1.6.8 1.6 1.7 0 1-.7 2.6-1 4-.3 1.2.6 2.2 1.8 2.2 2.1 0 3.6-2.7 3.6-5.9 0-2.4-1.6-4.3-4.6-4.3A4.8 4.8 0 0 0 7.2 10c0 .9.3 1.8.7 2.3a.3.3 0 0 1 .1.3l-.3 1c0 .2-.2.2-.3.1-1.2-.5-1.8-1.9-1.8-3.4 0-2.8 2.4-6.1 7.1-6.1 3.8 0 6.3 2.7 6.3 5.7 0 3.9-2.2 6.8-5.4 6.8-1.1 0-2.1-.6-2.4-1.2l-.7 2.5c-.2.9-.8 1.9-1.2 2.6A9 9 0 1 0 12 3z"/></svg></a>
                    </div>
                </div>
                <div>
                    <h3>Sign up now &amp; get 10% off</h3>
                    <p class="mag-offer">Be the first to know about our new arrivals and exclusive offers.</p>
                    <form class="mag-signup" action="{{ site_url() }}" method="get">
                        <label class="mag-sr" for="mag-email" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);">Email</label>
                        <input id="mag-email" type="email" name="email" placeholder="Your email address">
                        <button class="mag-sub" type="submit">SUBSCRIBE</button>
                    </form>
                </div>
            </div>
            <div class="mag-legal">
                <div class="mag-legal-links">
                    <a href="{{ site_url() }}terms-of-use">Terms &amp; conditions</a>
                    <a href="{{ site_url() }}privacy-policy">Privacy policy</a>
                </div>
            </div>
        </div>
    </footer>
</div>
</div>
@endsection
