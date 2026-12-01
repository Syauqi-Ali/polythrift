@push('style')
  <style>
    .catalog-hero {
      position: relative;
      overflow: hidden;
      padding: 2.4rem 0 3.8rem;
      background: linear-gradient(120deg, #f3f0e8 0%, #fbfaf7 70%, #fff 100%);
    }

    .catalog-hero::after {
      position: absolute;
      right: 7%;
      bottom: -11rem;
      width: 23rem;
      height: 23rem;
      border: 1px solid rgba(28, 56, 121, .08);
      border-radius: 50%;
      box-shadow: 0 0 0 2.5rem rgba(28, 56, 121, .025), 0 0 0 5rem rgba(28, 56, 121, .02);
      content: "";
      pointer-events: none;
    }

    .catalog-breadcrumb {
      position: relative;
      z-index: 1;
      margin-bottom: 2rem;
      font-size: 1.3rem;
    }

    .catalog-breadcrumb a {
      color: #64708a;
      text-decoration: none;
    }

    .catalog-breadcrumb .active {
      color: #1c3879;
    }

    .catalog-intro {
      position: relative;
      z-index: 1;
      max-width: 70rem;
    }

    .catalog-kicker {
      display: inline-flex;
      align-items: center;
      gap: .7rem;
      margin-bottom: 1rem;
      color: #8e6e32;
      font-size: 1.2rem;
      font-weight: 700;
      letter-spacing: .14em;
    }

    .catalog-intro h1 {
      margin: 0 0 1rem;
      color: #1c3879;
      font-size: clamp(3.2rem, 5vw, 5.2rem);
      font-weight: 700;
      line-height: 1.08;
    }

    .catalog-intro h1 span {
      color: #b68b43;
    }

    .catalog-intro p {
      max-width: 54rem;
      margin: 0;
      color: #636b78;
      font-size: 1.6rem;
      line-height: 1.7;
    }

    .catalog-page {
      padding: 3.6rem 0 6rem;
      background: #fbfaf7;
    }

    .catalog-toolbar {
      display: flex;
      align-items: end;
      justify-content: space-between;
      gap: 1.5rem;
      margin: 0 0 2rem;
    }

    .catalog-toolbar .catalog-label {
      margin: 0 0 .4rem;
      color: #9a7a42;
      font-size: 1.15rem;
      font-weight: 700;
      letter-spacing: .12em;
    }

    .catalog-toolbar h2 {
      margin: 0;
      color: #1c3879;
      font-size: 2.4rem;
      font-weight: 700;
    }

    .catalog-result {
      margin: 0;
      color: #6d7280;
      font-size: 1.4rem;
      white-space: nowrap;
    }

    .catalog-result span {
      color: #1c3879;
      font-weight: 700;
    }

    .catalog-page #filter {
      top: 0 !important;
      padding-top: 0 !important;
    }

    .catalog-page #filter .sidebar {
      display: flex;
      flex-direction: column;
      align-items: stretch;
      gap: .4rem !important;
      padding: 1.2rem !important;
      border: 1px solid #e8e4da;
      border-radius: 1.6rem !important;
      background: #fff !important;
      box-shadow: 0 1rem 2.8rem rgba(35, 44, 64, .05);
    }

    .catalog-page #filter .sidebar .nav-item,
    .catalog-page #filter .sidebar .nav-link {
      width: 100%;
    }

    .catalog-page #filter .sidebar .nav-link {
      padding: .9rem 1.1rem;
      border-radius: 1rem;
      color: #505a6d;
      font-size: 1.4rem;
      font-weight: 600;
      text-align: left;
      transition: background .2s ease, color .2s ease;
    }

    .catalog-page #filter .sidebar .nav-link.active {
      background: #1c3879;
      color: #fff;
    }

    .catalog-page #filter .sidebar .nav-link .badge {
      top: 50% !important;
      right: 1rem;
      left: auto !important;
      transform: translateY(-50%) !important;
      background: #b68b43 !important;
    }

    .catalog-page #filter .sidebar-section {
      margin-top: 1rem;
      overflow: hidden;
      border: 1px solid #e8e4da;
      border-radius: 1.6rem;
      background: #fff !important;
      box-shadow: 0 1rem 2.8rem rgba(35, 44, 64, .05);
    }

    .catalog-page #filter .sidebar-wrapper {
      padding: .5rem 1.4rem;
    }

    .catalog-page #filter .sidebar-list li {
      margin: .9rem 0;
      color: #505a6d;
      font-size: 1.35rem;
    }

    .catalog-page #filter input[type="checkbox"] {
      accent-color: #1c3879;
    }

    .catalog-page #product-container {
      align-items: stretch;
      --bs-gutter-y: 2rem;
    }

    .catalog-page .product-wrapper {
      height: 100%;
      min-height: 40rem;
      padding-bottom: 5.2rem;
      border: 1px solid #ece8df;
      border-radius: 1.5rem;
      box-shadow: 0 .8rem 2.4rem rgba(35, 44, 64, .06);
    }

    .catalog-page .product-wrapper:hover {
      border-color: #1c3879;
      box-shadow: 0 1.2rem 3rem rgba(28, 56, 121, .12);
      transform: translateY(-3px);
    }

    .catalog-page .product-wrapper .product-img {
      height: 27rem;
      background: #f3f1eb;
    }

    .catalog-page .product-wrapper .product-img img {
      object-fit: cover;
    }

    .catalog-page .product-wrapper .product-info {
      margin: 1.4rem 1.6rem 0;
    }

    .catalog-page .product-description .store-header {
      display: block;
      margin: 0 0 .6rem;
      border: 0 !important;
      background: transparent !important;
    }

    .catalog-page .product-description .store-header .table-wrapper {
      display: flex;
      align-items: center;
    }

    .catalog-page .product-description .store-header .form-check {
      gap: .8rem;
      margin-left: 0 !important;
    }

    .catalog-page .product-description .store-header i {
      margin-left: 0 !important;
      color: #8e6e32 !important;
      font-size: 1.3rem !important;
    }

    .catalog-page .product-description .store-header a {
      margin-left: 0 !important;
      color: #687080 !important;
      font-size: 1.25rem !important;
      font-weight: 600 !important;
    }

    .catalog-page .product-wrapper .product-details {
      display: -webkit-box;
      overflow: hidden;
      color: #242a36;
      font-size: 1.65rem;
      font-weight: 600;
      line-height: 1.35;
      -webkit-box-orient: vertical;
      -webkit-line-clamp: 2;
    }

    .catalog-page .product-wrapper .price {
      margin-top: .8rem;
    }

    .catalog-page .product-wrapper .price .new-price {
      color: #1c3879;
      font-size: 1.75rem;
      font-weight: 700;
    }

    .catalog-page .product-wrapper .product-cart-btn {
      right: 1.2rem;
      bottom: 1.2rem !important;
    }

    .catalog-page .product-wrapper .product-btn {
      padding: .9rem 1.5rem;
      border-radius: .9rem;
      background: #1c3879;
      font-size: 1.35rem;
    }

    .catalog-page .product-wrapper .product-btn:hover {
      background: #b68b43;
      color: #fff;
    }

    .catalog-page .modal {
      position: fixed;
      z-index: 1080;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
      background: rgba(18, 27, 47, .55);
    }

    .catalog-page .modal-content {
      position: relative;
      width: min(50rem, 100%);
      padding: 2.4rem;
      transform: none;
      border: 0;
      border-radius: 1.6rem;
      background: #fff;
      box-shadow: 0 2rem 5rem rgba(18, 27, 47, .2);
    }

    @media (max-width: 991.98px) {
      .catalog-page #filter {
        margin-bottom: 1rem;
      }

      .catalog-page .product-wrapper {
        min-height: 37rem;
      }
    }

    @media (max-width: 575.98px) {
      .catalog-hero {
        padding: 1.8rem 0 2.8rem;
      }

      .catalog-page {
        padding-top: 2.4rem;
      }

      .catalog-toolbar {
        align-items: start;
        flex-direction: column;
      }

      .catalog-page .product-wrapper {
        min-height: 34rem;
      }

      .catalog-page .product-wrapper .product-img {
        height: 22rem;
      }
    }

    .catalog-hero {
      padding: 2rem 0 1.6rem;
      border-bottom: 1px solid #eceff3;
      background: #fff;
    }

    .catalog-hero::after,
    .catalog-kicker {
      display: none;
    }

    .catalog-intro {
      max-width: none;
    }

    .catalog-eyebrow {
      margin: 0 0 .6rem;
      color: #777f8d;
      font-size: 1.2rem;
    }

    .catalog-eyebrow a {
      color: #1c3879;
      text-decoration: none;
    }

    .catalog-intro h1 {
      margin-bottom: .5rem;
      color: #1c3879;
      font-size: clamp(2.6rem, 3vw, 3.4rem);
    }

    .catalog-intro p {
      margin: 0;
      color: #687080;
      font-size: 1.4rem;
    }

    .catalog-page {
      padding: 2.8rem 0 5rem;
      background: #fff;
    }

    .catalog-toolbar {
      margin-bottom: 1.4rem;
    }

    .catalog-toolbar .catalog-label {
      margin-bottom: .2rem;
      font-size: 1.1rem;
    }

    .catalog-toolbar h2 {
      font-size: 2rem;
    }

    .catalog-page #filter {
      position: static !important;
      width: auto !important;
      padding-top: 0 !important;
    }

    .catalog-page #filter .filter-heading {
      margin: 0 0 1rem;
      color: #1c3879;
      font-size: 1.8rem;
      font-weight: 700;
    }

    .catalog-page #filter .sidebar {
      gap: .3rem !important;
      padding: .8rem !important;
      border: 1px solid #eceff3;
      border-radius: 1rem !important;
      background: #fff !important;
      box-shadow: none;
    }

    .catalog-page #filter .sidebar .nav-link {
      padding: .8rem 1rem;
      border-radius: .7rem;
      font-size: 1.3rem;
    }

    .catalog-page #filter .sidebar-section {
      margin-top: .8rem;
      border-color: #eceff3;
      border-radius: 1rem;
      box-shadow: none;
    }

    .catalog-page #filter .sidebar-wrapper {
      padding: .4rem 1.2rem;
    }

    .catalog-page #filter .sidebar-list li {
      margin: .7rem 0;
      font-size: 1.3rem;
    }

    .catalog-page #product-container {
      --bs-gutter-x: 1.6rem;
      --bs-gutter-y: 1.6rem;
    }

    .catalog-page .catalog-product-card {
      display: flex;
      min-height: 0;
      padding-bottom: 0;
      flex-direction: column;
      overflow: hidden;
      border: 1px solid #eceff3;
      border-radius: 1rem;
      background: #fff;
      box-shadow: 0 .4rem 1.6rem rgba(35, 44, 64, .04);
      transition: border-color .2s ease, box-shadow .2s ease;
    }

    .catalog-page .catalog-product-card:hover {
      border-color: #cbd4e4;
      box-shadow: 0 .8rem 2rem rgba(28, 56, 121, .08);
      transform: translateY(-2px);
    }

    .catalog-page .catalog-product-card .product-img {
      height: auto;
      aspect-ratio: 4 / 3;
      background: #f5f6f8;
    }

    .catalog-page .catalog-product-card .product-img > img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .catalog-page .catalog-product-card .product-info {
      margin: 0;
      padding: 1.2rem 1.4rem .4rem;
    }

    .catalog-page .catalog-product-store {
      display: inline-flex;
      align-items: center;
      gap: .6rem;
      margin-bottom: .7rem;
      color: #687080;
      font-size: 1.2rem;
      text-decoration: none;
    }

    .catalog-page .catalog-product-store i {
      color: #1c3879;
    }

    .catalog-page .catalog-product-card .product-details {
      color: #242a36;
      font-size: 1.5rem;
    }

    .catalog-page .catalog-product-card .price {
      margin-top: .6rem;
    }

    .catalog-page .catalog-product-card .price .new-price {
      color: #1c3879;
      font-size: 1.6rem;
    }

    .catalog-page .catalog-product-card .product-cart-btn {
      position: static;
      margin: auto 1.4rem 1.4rem;
      padding-top: 1rem;
    }

    .catalog-page .catalog-product-card .product-btn {
      display: block;
      width: 100%;
      padding: .8rem 1rem;
      border-radius: .7rem;
      background: #1c3879;
      font-size: 1.3rem;
      text-align: center;
    }

    .catalog-page .catalog-product-card .product-btn:hover {
      background: #152b5e;
      color: #fff;
    }

    @media (max-width: 575.98px) {
      .catalog-hero {
        padding: 1.6rem 0 1.2rem;
      }

      .catalog-page {
        padding-top: 2rem;
      }

      .catalog-page #filter .sidebar {
        flex-direction: row;
        flex-wrap: wrap;
      }

      .catalog-page #filter .sidebar .nav-item {
        width: auto !important;
        flex: 1 1 calc(33.333% - .5rem);
      }

      .catalog-page #filter .sidebar .nav-link {
        width: 100%;
      }

      .catalog-page #filter .sidebar-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .3rem 1rem;
      }

      .catalog-page .catalog-product-card .product-img {
        height: auto;
        aspect-ratio: 4 / 3;
      }
    }
  </style>
@endpush
