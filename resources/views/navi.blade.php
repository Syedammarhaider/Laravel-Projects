@extends('layouts.main')

<!-- Link to external CSS -->
<link rel="stylesheet" href="{{ asset('css/navi.css') }}">
<style>
    /* Force show menu toggle button and ensure proper layering */
    .menu-toggle {
        position: fixed !important;
        top: 20px !important;
        left: 20px !important;
        z-index: 9999 !important;
        background: linear-gradient(45deg, #ff6f61, #00f0ff) !important;
        border: none !important;
        color: white !important;
        width: 50px !important;
        height: 50px !important;
        border-radius: 50% !important;
        cursor: pointer !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 1.5rem !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3) !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    .menu-toggle i {
        color: white !important;
    }

    /* Ensure header and nav-bar don't overlap toggle */
    #header, .nav-bar, .nav-list {
        z-index: 1 !important;
    }

    /* Ensure content is visible */
    .main-content {
        z-index: 1;
        position: relative;
    }
</style>
@section('content')
    <div class="navi-container">
        <!-- Navigation -->
        <nav class="nav">
            <div class="nav-container">
                <a href="#" class="logo-btn">MyWebsite</a>
                <div class="nav-links">
                    <a href="#home" class="nav-btn active">Home</a>
                    <a href="#about" class="nav-btn">About</a>
                    <a href="#contact" class="nav-btn">Contact</a>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero" id="home">
            <div class="hero-content">
                <h1>Welcome to Our Website</h1>
                <p>Discover amazing content and seamless navigation</p>
            </div>
        </section>

        <!-- Main Content -->
        <section class="content-section" id="about">
            <!-- Content Navigation Buttons -->
            <div class="content-nav">
                <a href="#content1" class="content-nav-btn">Content 1</a>
                <a href="#content2" class="content-nav-btn">Content 2</a>
                <a href="#content3" class="content-nav-btn">Content 3</a>
                <a href="#content4" class="content-nav-btn">Content 4</a>
                <a href="#content5" class="content-nav-btn">Content 5</a>
                <a href="#content6" class="content-nav-btn">Content 6</a>
                <a href="#content7" class="content-nav-btn">Content 7</a>
                <a href="#content8" class="content-nav-btn">Content 8</a>
                <a href="#content9" class="content-nav-btn">Content 9</a>
            </div>

            <!-- Content Sections with Animated Paragraphs -->
            <h2 class="section-heading" id="content1">Content One</h2>
            <div class="para-container">
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
            </div>

            <h2 class="section-heading" id="content2">Content Two</h2>
            <div class="para-container">
                <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>
            </div>

            <h2 class="section-heading" id="content3">Content Three</h2>
            <div class="para-container">
                <p>Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem.</p>
            </div>


            <h2 class="section-heading" id="content4">Content Four</h2>
            <div class="para-container">
<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sed eius maxime at nisi atque totam ullam quidem ipsa culpa eos, accusantium similique quisquam, sunt vel. Ipsa ad dolore vel laborum!
Nostrum mollitia soluta deserunt nesciunt sequi fugit libero doloribus asperiores itaque architecto reprehenderit expedita, recusandae odio, facere voluptatum voluptas dolorem delectus ducimus. Explicabo optio illo ut atque quidem molestias ullam?
Pariatur, neque! Facilis earum magni eius a assumenda culpa eos expedita ipsum laborum. Non accusamus voluptatem autem error aut esse itaque expedita, totam quisquam ipsum nulla officia molestiae libero asperiores?
Nobis aut voluptate cupiditate accusamus sapiente maiores harum officiis corporis vero blanditiis, quos commodi ad ipsum omnis a dolorum veniam! Nisi nemo rem aut nobis ullam eos sunt nulla magni!
Aliquid sequi laborum voluptatem nesciunt necessitatibus expedita eaque repellat vel! Nemo consectetur praesentium adipisci. Expedita obcaecati, aspernatur nisi amet autem vitae asperiores minus animi dolore in pariatur natus at eaque?
Tempore quo eveniet odit, quos odio veritatis veniam ullam est. Alias atque rerum nisi. Repellendus temporibus natus facilis minus. Possimus omnis corrupti saepe porro neque mollitia ut quibusdam, ratione quas.
Non, sunt dicta laborum nihil deleniti soluta consequatur pariatur ullam ipsam animi et dolor quod quae aut! Molestiae voluptatibus facilis reprehenderit fuga illum rem, possimus temporibus consequuntur! Atque, ullam alias.
Sed deleniti aliquid et suscipit odit, eum necessitatibus corporis reiciendis dolorem distinctio omnis natus at quibusdam libero inventore totam cum consectetur atque voluptate maxime. Pariatur cum a repudiandae eligendi eum.
Rerum, quis, id quod quisquam odit qui beatae non veniam nobis debitis sit, sint dicta quidem expedita perferendis quae! Voluptatibus dolor numquam mollitia recusandae error eius debitis iste ducimus nemo.
Ab dolorem facilis magnam recusandae consectetur dicta explicabo debitis aut, incidunt iusto libero ipsam sapiente, fugit enim unde delectus molestias quae assumenda quibusdam quod id quam! Itaque modi perspiciatis molestiae!</p>
        </div>


            <h2 class="section-heading" id="content5">Content Five</h2>
            <div class="para-container">
<p>
    Lorem ipsum, dolor sit amet consectetur adipisicing elit. A, temporibus sapiente? Delectus sint doloribus ut nemo esse voluptatem minima rem eos nostrum at alias eius ducimus dolorem, a modi repellendus?
    Repellendus, dolores maiores distinctio cupiditate, voluptates vero eligendi consequatur odio provident libero quod modi ipsam porro nemo, magnam doloribus adipisci sit nostrum vitae ratione aut ipsa impedit? Eos, labore velit.
    Vitae, dolorem voluptatum quo quaerat voluptas modi necessitatibus fuga nostrum quia in velit mollitia reprehenderit magni impedit eaque quod animi! Qui sit aliquid optio magni nulla necessitatibus laborum dolore minus!
    Facilis corporis voluptas consequuntur dolore sequi nostrum mollitia? Maxime, quidem. Iure, sunt. Odit, debitis saepe voluptatum similique quos sint neque laborum sit perferendis voluptates ipsum facilis rerum aspernatur aut magnam!
</p>            </div>


            <h2 class="section-heading" id="content6">Content Six</h2>
            <div class="para-container">

<p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Beatae, in? Quisquam et maiores accusantium ipsa sequi, cum officiis illo provident blanditiis laborum nemo quod natus porro quis cumque, beatae error.
Delectus, sit? Nihil, suscipit deserunt molestias, consectetur temporibus numquam eos dolorem voluptatem id veritatis exercitationem magni aliquid minus aspernatur eligendi blanditiis enim ipsa, sunt et odio cupiditate. Incidunt, aliquam nesciunt?
Dignissimos est iste odio, laudantium nesciunt ad, atque nihil tempora magnam maxime, explicabo tenetur dolorem pariatur error eum possimus officia! Iusto molestias natus ducimus, alias provident quia explicabo. Vero, neque.
Doloremque autem esse tenetur unde architecto debitis suscipit fugiat distinctio, voluptates consectetur ullam velit ex, quaerat omnis, laboriosam expedita voluptatibus iste possimus tempora odio magnam illum minus pariatur optio. Aliquam.
Soluta, inventore modi! Sequi omnis sunt magnam ipsam aperiam nulla magni eius eveniet asperiores cumque iusto dignissimos reiciendis, quaerat doloribus illum consectetur illo labore, odit maiores dolor saepe repellendus assumenda!
Doloremque soluta excepturi magnam corrupti ducimus fuga quibusdam modi ullam? Voluptates debitis enim, rem excepturi neque, sequi quisquam iure voluptate aut est incidunt voluptatum unde aspernatur porro fuga commodi animi!
Ad atque veniam ea exercitationem nam porro excepturi veritatis quas, et, odio placeat incidunt accusamus. Nisi fugit vel, quasi hic debitis ducimus error, harum sapiente, repellat enim ipsum fugiat provident.
Praesentium laboriosam doloribus maiores aperiam hic quasi sed necessitatibus facilis ipsum maxime quas repellendus tempore quos illum qui nam quisquam ducimus voluptatibus eligendi, modi provident earum accusamus accusantium labore? Ut?
Quam alias earum temporibus nihil placeat eveniet amet repudiandae libero. Dolorum nisi exercitationem molestias! Molestias atque tempore ipsam doloribus quia, ducimus, rem accusamus debitis facere repellendus harum quos alias blanditiis.
Possimus dolorum enim cum id inventore voluptate, consequatur, animi et similique non aperiam aspernatur excepturi nostrum nisi asperiores dolores cupiditate velit debitis error aut. Non quia et itaque molestias repudiandae.
Tenetur dicta, eius corporis quibusdam error vel adipisci sed in tempora nemo nam non veritatis beatae veniam ea quis maiores quod praesentium fuga repudiandae aliquam culpa illum unde. Ipsum, in.
Voluptatibus quo maxime, expedita mollitia, blanditiis exercitationem ipsum debitis consequuntur eveniet ad distinctio itaque! Officia, aspernatur eaque quos iste sed, quis, quas a vero optio reiciendis facere repellendus sapiente totam.
Optio, vero? Maiores voluptates necessitatibus aut, minima aliquid culpa sint, aliquam architecto optio voluptatem at quo molestias eveniet dolor hic maxime ex officia soluta eligendi quasi corporis accusantium eaque ut!
Perferendis doloribus placeat illum, quas blanditiis, delectus sed quidem minima a necessitatibus minus animi maxime. Sit minus officia nihil accusantium, ea eum veritatis nam eveniet, eligendi temporibus harum natus blanditiis!
Amet quaerat vel ratione natus culpa? Inventore velit autem corporis culpa voluptates dicta possimus! Mollitia eligendi eum nam, animi tempora error. Id provident vel nulla eos quae maiores deserunt atque?
Magnam qui quisquam harum modi animi quas quasi, accusamus deleniti beatae non nobis repellendus veritatis esse rerum minima repudiandae? Hic veniam soluta iure ipsa recusandae? Vel minus dicta distinctio fuga!
Eaque, nam? Quis voluptates beatae molestiae officia fuga quo ab, eius dicta, aliquam recusandae, voluptatem ad. Vel, possimus velit nostrum error, dolorum mollitia, labore natus quia eaque reiciendis et blanditiis.
Aut, doloremque. Perspiciatis, natus! Assumenda sit culpa veniam praesentium quo quos cum rem nihil, qui temporibus id perferendis natus maiores deleniti error ducimus dolor numquam quasi ab, explicabo quod nulla!
Perspiciatis similique suscipit optio ad molestiae ut nihil cupiditate voluptate quas veritatis, dolorum distinctio delectus, voluptas quia voluptates. Ea ipsam beatae minima fuga facere, aut voluptatem deserunt in debitis corrupti.
Sequi libero vitae aliquam sit ex esse autem ullam nulla, explicabo quibusdam nemo nesciunt debitis ipsa porro animi qui cumque modi eum corporis ipsam voluptatibus neque. Aliquid doloremque recusandae maiores.</p>        </div>


            <h2 class="section-heading" id="content7">Content Seven</h2>
            <div class="para-container">
<p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Rem repellendus, sequi blanditiis, explicabo voluptas accusantium cupiditate nostrum unde sunt eius incidunt nemo fugiat neque cumque perferendis voluptates exercitationem, laudantium veritatis?</p>            </div>



            <h2 class="section-heading" id="content8">Content Eight</h2>
            <div class="para-container">
<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequuntur nesciunt, iusto est provident nostrum sit labore harum numquam dicta in. Tenetur eos, nobis tempore rem explicabo corrupti dolores cum dolorum?
Sunt optio architecto recusandae quis cumque tempore minima dignissimos, voluptas corporis id officiis quibusdam ipsa et, laboriosam delectus vitae aperiam excepturi. Asperiores dolore nobis recusandae, non aliquam impedit ea provident!
Voluptatem sit repudiandae, minima modi facere maiores voluptatibus deserunt, libero nobis molestias aut! Sed sapiente, impedit facere totam reiciendis illum recusandae fugit quaerat aliquam ipsum repellat, veritatis, maxime veniam tenetur.
Nemo cum magnam deleniti nobis, quo blanditiis nisi, quidem quas asperiores dolore natus repudiandae ab voluptas placeat eius vero dolorum architecto velit et unde? Excepturi distinctio provident sit nemo possimus?</p>            </div>



            <h2 class="section-heading" id="content9">Content Nine</h2>
            <div class="para-container">
<p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. A impedit aspernatur iure ratione temporibus earum? Aspernatur quae, beatae perferendis animi tempore delectus praesentium porro fuga odio iusto asperiores? Cupiditate, nemo!
Necessitatibus voluptates nisi repudiandae soluta eligendi quidem assumenda maxime obcaecati! Facilis ab laborum harum provident, expedita, tenetur unde sed maxime cumque totam magnam corporis dignissimos officiis iusto soluta, repellat esse!
Incidunt eveniet at ut tenetur commodi sunt adipisci ea officiis nam consequuntur! Fuga consequuntur maxime eos molestiae ipsa laborum mollitia, dicta soluta sint facilis corporis quo dolorum animi delectus veniam.</p>            </div>

            
 
<!-- Contact Section with Footer -->
<section id="contact">
                <div class="footer container">
                    <div class="brand">
                        <h1><span>S</span>yed <span>A</span>mmar <span>H</span>aider</h1>
                    </div>
                    <h2>Your Complete Web Solution</h2>
                    <div class="social-icon">
                        <div class="social-item">
                            <a href="https://www.facebook.com/share/1LzG7xangW/?mibextid=wwXIfr" target="_blank" aria-label="Facebook">
                                <ion-icon name="logo-facebook"></ion-icon>
                            </a>
                        </div>
                        <div class="social-item">
                            <a href="https://x.com/syed_ammar_45?s=21" target="_blank" aria-label="Twitter">
                                <ion-icon name="logo-twitter"></ion-icon>
                            </a>
                        </div>
                        <div class="social-item">
                            <a href="https://www.instagram.com/ammar_sigma1?igsh=cmppdmhoN2pybzR1&utm_source=qr" target="_blank" aria-label="Instagram">
                                <ion-icon name="logo-instagram"></ion-icon>
                            </a>
                        </div>
                        <div class="social-item">
                            <a href="https://youtube.com/@ourlifeandrules?si=TvMy-p2NnbzZj1Hp" target="_blank" aria-label="YouTube">
                                <ion-icon name="logo-youtube"></ion-icon>
                            </a>
                        </div>
                    </div>
                    <p>Copyright © 2025 AMMAR. All rights reserved</p>
                </div>
            </section>

            <!-- Back to Top Button -->
            <button class="back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
                Back to Top
            </button>
        </section>
    </div>
@endsection


<!-- Link to external JS -->
<script src="{{ asset('js/navi.js') }}"></script>