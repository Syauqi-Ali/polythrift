<style>
.footer-link ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.footer-link ul li {
  position: relative;
  padding: 0.5rem 0;
}

.footer-link ul li a {
  position: relative;
  display: inline-block;
  text-decoration: none;
  color: inherit;
  padding-bottom: 0.4rem;
}

.footer-link ul li a::after {
  content: "";
  position: absolute;
  bottom: 0;
  left: 0;
  width: 0;
  height: 2px;
  background-color: rgb(243, 243, 243);
  transition: width 0.3s ease;
}

.footer-link ul li a:hover::after {
  width: 100%;
}

</style>

<section class="product footer" id="footer">
  <div class="container">
    <div class="footer-section">
      <div class="row gy-5">
        <div class="col-lg-4 col-sm-6">
          <div class="footer-order" style="margin-right:5rem;">
            <div class="logo mb-5">
              <img src="{{ asset('images/brands/png/icon.png') }}" height="36px" alt="logo">
            </div>
            <div class="footer-link order-link">
                <p style="font-size: 1.5rem">
                    <strong style="font-size: 1.60rem;">
                      Poly<span style="color: #5CA3E6;"> THRIFT</span>
                    </strong>
                    sebuah platform yang menyediakan berbagai macam produk fashion, mulai dari pakaian, sepatu, aksesori, hingga barang-barang vintage yang unik dan sulit ditemukan.
                  </p>
            </div>
          </div>
        </div>
        <div class="col-lg-2 col-sm-6">
          <div class="about-us">
            <h4 class="footer-heading footer-title">
              Menu Website
            </h4>
            <div class="footer-link about-link">
              <ul>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/product/regular') }}">Produk</a></li>
                <li><a href="{{ url('/stores') }}">Toko</a></li>
                <li><a href="{{ url('/about-us') }}">Tentang Kami</a></li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-2 col-sm-6">
          <div class="links">
            <h4 class="footer-heading footer-title">
              Menu Lainnya
            </h4>
            <div class="footer-link useful-link">
              <ul>
                <li><a href="{{ url('/user/profile') }}">Profil</a></li>
                <li><a href="{{ url('/user/cart') }}">Keranjang</a></li>
                <li><a href="{{ url('/user/wishlist') }}">Favorite</a></li>
                <li><a href="{{ url('/user/order') }}">Pesanan</a></li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-sm-6">
          <div class="contact-info">
            <h4 class="footer-heading footer-title">
              Info Kontak
            </h4>
            <div class="footer-link contact-link">
              <div class="address">
                <div class="icon">
                  <span>
                    <svg width="44" height="45" viewBox="0 0 44 45" fill="none"
                      xmlns="http://www.w3.org/2000/svg">
                      <circle cx="21.9995" cy="22.9961" r="20" stroke="#ffffff"></circle>
                      <g clip-path="url(#clip0_2343_13859)">
                        <path
                          d="M22.0218 13.9961C26.4153 14.0049 29.7134 17.7202 28.8665 21.6964C28.4484 23.66 27.5123 25.4261 26.3138 27.0614C25.1774 28.6116 23.9185 30.0879 22.6867 31.5779C22.2178 32.1454 21.804 32.1262 21.3001 31.5795C19.1664 29.2642 17.2295 26.8278 15.9102 24.0253C15.3696 22.8757 14.9978 21.6836 14.9995 20.4176C15.003 16.8701 18.1568 13.9881 22.0218 13.9961ZM22.0297 30.36C22.9045 29.2763 23.7479 28.3049 24.5037 27.2782C25.8116 25.5008 26.9568 23.6407 27.4616 21.5142C28.0739 18.934 26.466 16.3499 23.7566 15.5367C21.0149 14.713 18.0326 15.9324 16.8743 18.344C16.1858 19.777 16.3188 21.2091 16.8647 22.6413C17.6756 24.7695 18.9512 26.6632 20.399 28.4655C20.8889 29.0764 21.4226 29.6576 22.0297 30.36Z"
                          fill="white"></path>
                        <path
                          d="M24.7977 20.4357C24.7916 21.8486 23.5204 22.9982 21.9728 22.9886C20.4567 22.9797 19.2005 21.8197 19.1987 20.4253C19.1961 19.0148 20.4664 17.85 22.0043 17.8516C23.5432 17.8532 24.8029 19.0188 24.7977 20.4357ZM23.3953 20.4213C23.3953 19.7156 22.7873 19.1481 22.021 19.1384C21.2371 19.128 20.6011 19.702 20.6011 20.4213C20.6011 21.1253 21.2109 21.6937 21.9772 21.7033C22.7663 21.7121 23.3953 21.143 23.3953 20.4213Z"
                          fill="white"></path>
                      </g>
                      <defs>
                        <clipPath id="clip0_2343_13859">
                          <rect width="14" height="18" fill="white" transform="translate(14.9995 13.9961)">
                          </rect>
                        </clipPath>
                      </defs>
                    </svg>
                  </span>
                </div>
                <div class="details">
                  <h4 class="footer-heading">Alamat :</h4>
                  <p>Deket Poliwangi</p>
                </div>
              </div>
              <div class="phone address">
                <div class="icon">
                  <span>
                    <svg width="44" height="45" viewBox="0 0 44 45" fill="none"
                      xmlns="http://www.w3.org/2000/svg">
                      <circle cx="21.9995" cy="22.9961" r="20" stroke="#ffffff"></circle>
                      <g clip-path="url(#clip0_56_7)">
                        <path
                          d="M26.9779 30.9959C25.7937 30.9581 24.6221 30.5625 23.5005 30.0096C19.5679 28.0716 16.6582 25.1275 14.8109 21.1599C14.2944 20.0502 13.9265 18.8947 14.0112 17.6423C14.0558 16.9879 14.2937 16.4177 14.7489 15.9459C15.1954 15.4839 15.6439 15.0233 16.1124 14.5833C16.9448 13.8008 17.8545 13.7981 18.6795 14.5866C19.3846 15.2596 20.075 15.9492 20.7514 16.6514C21.5858 17.5175 21.5732 18.3743 20.7348 19.2431C20.3969 19.5935 20.051 19.9387 19.6925 20.2685C19.5419 20.4072 19.5299 20.5161 19.6205 20.692C20.257 21.9198 21.1526 22.9459 22.1916 23.8359C22.8434 24.3941 23.5884 24.8434 24.2909 25.3425C24.4555 25.46 24.5754 25.4295 24.7174 25.2814C25.1092 24.8753 25.5058 24.4704 25.9276 24.0954C26.6407 23.4616 27.5164 23.4689 28.2035 24.1259C28.9725 24.8607 29.7269 25.6113 30.4647 26.3772C31.1558 27.0953 31.1784 27.9907 30.5187 28.7333C30.0415 29.2709 29.5317 29.782 29.0105 30.2784C28.4727 30.7915 27.8003 30.9952 26.9779 30.9959ZM27.0239 30.1377C27.6637 30.1616 28.1902 29.9307 28.6247 29.4647C28.9645 29.1004 29.3198 28.7499 29.6703 28.3962C30.2688 27.7922 30.2734 27.4119 29.6796 26.8199C29.0365 26.1781 28.3921 25.5376 27.7463 24.8985C27.2265 24.3841 26.8546 24.3848 26.3241 24.9045C25.9203 25.3 25.5244 25.7036 25.1206 26.0985C24.7974 26.415 24.5148 26.4774 24.1316 26.2418C23.4165 25.8011 22.6768 25.3823 22.0303 24.8534C20.6835 23.7523 19.5132 22.4853 18.7561 20.8917C18.5062 20.3661 18.5576 20.1597 18.9861 19.7502C19.3706 19.3825 19.7545 19.0141 20.1243 18.6325C20.6122 18.1301 20.6115 17.7518 20.1237 17.2586C19.4472 16.5724 18.7641 15.8921 18.0764 15.2171C17.5952 14.7446 17.1827 14.7512 16.6922 15.2284C16.311 15.5994 15.9478 15.989 15.5586 16.3507C15.0221 16.8491 14.8255 17.4597 14.8695 18.1739C14.9275 19.117 15.2221 19.9964 15.6179 20.838C17.3853 24.5985 20.1457 27.402 23.8823 29.2424C24.8707 29.7302 25.9036 30.0959 27.0239 30.1377Z"
                          fill="white"></path>
                      </g>
                      <defs>
                        <clipPath id="clip0_56_7">
                          <rect width="17" height="17" fill="white" transform="translate(13.9995 13.9961)">
                          </rect>
                        </clipPath>
                      </defs>
                    </svg>
                  </span>
                </div>
                <div class="details">
                  <h4 class="footer-heading">No telepon :</h4>
                  <p>+62 8123456789</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <hr>
  </div>
</section>
