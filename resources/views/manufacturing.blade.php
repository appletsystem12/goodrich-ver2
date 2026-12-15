{{-- Manufacturing Excellence page. --}}
@extends('layouts.app')

@section('title', 'Manufacturing Excellence | GoodRich Cereals')
@section('meta_description', 'Discover GoodRich Cereals advanced manufacturing facilities, processing technology, and commitment to quality.')

@push('styles')
<link href="https://cdn.jsdelivr.net/foundation/5.5.0/css/foundationn.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.css" rel="stylesheet">
<style>
  .video-banner-mute {
    position: absolute;
    z-index: 2;
    right: 20px;
    bottom: 20px;
    padding: 9px 14px;
    border: 0;
    border-radius: 20px;
    background: rgba(14, 71, 33, 0.9);
    color: #fff;
    font: inherit;
    cursor: pointer;
  }
  .video-banner-mute:hover {
    background: #187537;
  }

  /* How It's Made: one potato travels 1 -> 2 -> 3 and drops into the pack as the page scrolls */
  .potato-journey { position: relative; display: inline-block; z-index: 5; }
  .potato-journey__static { display: block; max-width: 100%; }
  .potato-journey__stop, .potato-journey__potato { display: none; }
  .potato-journey.is-animated .potato-journey__static { visibility: hidden; }
  .potato-journey.is-animated .potato-journey__stop,
  .potato-journey.is-animated .potato-journey__potato { display: block; }
  .potato-journey__stop {
    position: absolute; width: 72.2%; aspect-ratio: 1; transform: translate(-50%, -50%);
    animation: potato-float 3.6s ease-in-out infinite; transition: opacity .3s;
  }
  /* the travelling potato is sitting on this stop, so hide the copy underneath it */
  .potato-journey__stop.is-occupied { opacity: 0; }
  @keyframes potato-float {
    0%, 100% { transform: translate(-50%, -50%) rotate(0deg); }
    50% { transform: translate(-50%, calc(-50% - 10px)) rotate(4deg); }
  }
  .potato-journey__potato {
    position: absolute; left: 0; top: 0; width: 72.2%; aspect-ratio: 1;
    will-change: transform, opacity; pointer-events: none;
  }
  .potato-journey__potato img { position: absolute; inset: 0; width: 100%; height: 100%; }
  .img_bm.is-packed { animation: potato-packed .7s cubic-bezier(.3, 1.6, .5, 1); }
  @keyframes potato-packed {
    0% { transform: scale(1); }
    35% { transform: scale(1.06, .95); }
    65% { transform: scale(.98, 1.03); }
    100% { transform: scale(1); }
  }
</style>
@endpush

@section('content')
<div style="overflow-x:hidden">
   <section class="inner_banner_Frozen manf_banner">
    {{-- <div class="text-center">
       <img src="{{ asset('images/manufacturing-field.png') }}" class="img-fluid width-100" />
    </div>
    <div class="inner_banner_content m-0">
      <h1 class="banner-heading-title-2">Manufacturing  <br>Excellence</h1>
    </div> --}}
    <div class="video-banner-wrap video_bx" data-video-player>
      <video autoplay muted loop playsinline preload="auto" class="video-banner">
        <source src="{{ asset('images/videos/manf-video.mp4') }}" type="video/mp4">
      </video>
      <button type="button" class="video-banner-mute" aria-label="Unmute video" aria-pressed="false">
        Unmute
      </button>
    </div>
    <div class="slider-marq-wrap">
      <div class="slider-marq-cont">
        Premium Potato Processing • Global Quality • Consistent Excellence •
      </div>
      <div class="slider-marq-cont">Premium Potato Processing • Global Quality • Consistent Excellence •</div>
      <div>
    </div>
  </section>
  <section class="facilities_adv_sect">
  <div class="container">
    <h4>State-<span class="lined-italic">of-the </span>-art facilities & <br> Advanced Technology </h4>
        <div class="facilities_adv_wrap">
          <div class="lefr_bx">
            <div class="icon_bx">
              <svg width="39" height="52" viewBox="0 0 39 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10.0004 34.0452C9.93038 34.1582 9.87338 34.2482 9.82038 34.3402C9.21838 35.3712 8.61838 36.4042 8.01838 37.4362C6.56038 39.9442 5.10238 42.4522 3.64538 44.9602C3.58538 45.0612 3.52038 45.1602 3.47538 45.2682C3.33938 45.5842 3.56238 45.9222 3.90138 45.9152C3.99638 45.9142 4.09138 45.8892 4.18438 45.8652C4.84538 45.6972 5.50537 45.5262 6.16638 45.3582C6.98138 45.1492 7.79638 44.9362 8.61438 44.7332C9.38237 44.5422 10.1484 44.8982 10.5284 45.5602C10.5824 45.6522 10.6284 45.7492 10.6774 45.8432C11.3994 47.2462 12.1224 48.6492 12.8444 50.0522C12.8834 50.1282 12.9224 50.2032 12.9634 50.2792C13.0584 50.4572 13.2074 50.5402 13.4094 50.5292C13.6114 50.5182 13.7464 50.4132 13.8194 50.2272C13.8434 50.1672 13.8634 50.1062 13.8834 50.0452C14.1044 49.4002 14.3264 48.7542 14.5474 48.1092C15.6424 44.9122 16.7374 41.7172 17.8314 38.5202C17.8724 38.4002 17.9054 38.2772 17.9414 38.1582C17.4924 37.6822 17.0564 37.2142 16.6174 36.7492C16.5514 36.6812 16.4734 36.6232 16.4024 36.5582C16.1684 36.3392 15.8934 36.2972 15.5994 36.3962C15.3674 36.4722 15.1384 36.5622 14.9144 36.6602C14.5924 36.8012 14.2774 36.9592 13.9564 37.1042C13.6354 37.2482 13.3044 37.3672 12.9544 37.4252C12.2884 37.5322 11.7334 37.3352 11.2994 36.8152C11.1204 36.6002 10.9794 36.3612 10.8704 36.1062C10.7534 35.8302 10.6484 35.5522 10.5424 35.2722C10.4314 34.9822 10.3294 34.6912 10.2144 34.4042C10.1684 34.2882 10.1274 34.1642 10.0004 34.0452ZM20.8584 38.1662C20.8714 38.2102 20.8814 38.2502 20.8954 38.2902C21.0524 38.7542 21.2104 39.2192 21.3694 39.6832C22.5454 43.1212 23.7224 46.5612 24.8994 49.9992C24.9304 50.0912 24.9594 50.1842 25.0014 50.2692C25.1684 50.6032 25.6024 50.6302 25.8124 50.3202C25.8724 50.2322 25.9164 50.1342 25.9654 50.0392C26.6924 48.6272 27.4194 47.2142 28.1464 45.8022C28.1964 45.7072 28.2404 45.6092 28.2974 45.5202C28.6464 44.9772 29.1424 44.6932 29.7924 44.6842C30.0084 44.6812 30.2134 44.7352 30.4204 44.7882C31.8134 45.1482 33.2084 45.5052 34.6024 45.8612C34.7054 45.8872 34.8104 45.9092 34.9154 45.9162C35.2334 45.9342 35.4714 45.5332 35.3344 45.2832C35.2824 45.1912 35.2354 45.0962 35.1814 45.0032C33.4614 42.0442 31.7404 39.0842 30.0194 36.1252C29.6494 35.4882 29.2814 34.8522 28.9094 34.2172C28.8754 34.1602 28.8614 34.0672 28.7474 34.0842C28.7144 34.1452 28.6734 34.2072 28.6464 34.2752C28.5234 34.5822 28.4064 34.8922 28.2854 35.1982C28.1534 35.5352 28.0264 35.8762 27.8814 36.2072C27.7664 36.4722 27.6054 36.7132 27.4054 36.9242C27.0714 37.2742 26.6654 37.4522 26.1794 37.4532C25.8874 37.4532 25.6044 37.3932 25.3354 37.2912C25.0264 37.1772 24.7244 37.0422 24.4214 36.9082C24.1484 36.7882 23.8804 36.6562 23.6064 36.5372C23.4704 36.4792 23.3284 36.4302 23.1854 36.3892C22.8994 36.3052 22.6354 36.3422 22.4104 36.5502C22.2614 36.6882 22.1074 36.8202 21.9694 36.9672C21.6034 37.3552 21.2444 37.7492 20.8584 38.1662ZM32.3674 8.29116H32.3844C32.3844 7.90716 32.3904 7.52416 32.3814 7.14016C32.3794 7.01516 32.3454 6.88816 32.3144 6.76516C32.2784 6.61816 32.1754 6.52116 32.0334 6.48516C31.8784 6.44716 31.7184 6.41216 31.5614 6.41016C31.1774 6.40916 30.7934 6.42016 30.4104 6.44116C29.9934 6.46216 29.5794 6.46816 29.1654 6.40916C28.5484 6.32216 28.0574 6.03516 27.7304 5.50016C27.5974 5.28216 27.4824 5.05316 27.3814 4.81816C27.2644 4.54516 27.1734 4.25916 27.0664 3.98116C26.9634 3.71216 26.8614 3.44216 26.7474 3.18016C26.6914 3.05316 26.6134 2.93616 26.5354 2.82216C26.4204 2.65716 26.2564 2.59816 26.0594 2.63516C25.9964 2.64816 25.9334 2.65816 25.8734 2.68116C25.6634 2.75816 25.4514 2.83016 25.2464 2.91916C24.9244 3.06116 24.6084 3.21716 24.2894 3.36216C23.9874 3.50016 23.6784 3.61716 23.3534 3.68516C22.7934 3.80116 22.2694 3.72116 21.8004 3.38516C21.6104 3.24716 21.4264 3.09816 21.2614 2.93316C20.9904 2.66116 20.7404 2.36916 20.4734 2.09316C20.2734 1.88616 20.0734 1.67516 19.8524 1.49416C19.4974 1.20116 19.3004 1.20416 18.9444 1.49616C18.7394 1.66516 18.5524 1.85716 18.3684 2.05016C18.1174 2.31216 17.8794 2.58616 17.6284 2.84816C17.4074 3.08016 17.1654 3.28916 16.8904 3.45816C16.5724 3.65116 16.2294 3.74416 15.8544 3.73316C15.4974 3.72116 15.1594 3.62916 14.8324 3.49516C14.5064 3.36216 14.1904 3.20816 13.8684 3.06516C13.6164 2.95216 13.3624 2.84016 13.1054 2.73816C12.9874 2.69116 12.8614 2.66016 12.7364 2.63616C12.5414 2.59816 12.3764 2.65816 12.2624 2.82616C12.1954 2.92216 12.1284 3.02016 12.0794 3.12516C11.9894 3.31816 11.9064 3.51516 11.8304 3.71516C11.7174 4.01416 11.6244 4.31916 11.5004 4.61516C11.3834 4.89916 11.2564 5.18416 11.1034 5.45016C10.7704 6.02516 10.2554 6.33016 9.59937 6.41416C9.19438 6.46616 8.79138 6.46116 8.38638 6.44016C8.01338 6.42016 7.64038 6.40816 7.26638 6.40916C7.10938 6.41016 6.94938 6.44316 6.79338 6.47716C6.62238 6.51416 6.51938 6.63316 6.47138 6.79916C6.45338 6.85916 6.44638 6.92416 6.43438 6.98716C6.37538 7.32616 6.40138 7.66716 6.41538 8.00816C6.43138 8.40216 6.44838 8.79716 6.44538 9.19116C6.44338 9.40216 6.41437 9.61816 6.37238 9.82516C6.27238 10.3162 6.02238 10.7162 5.60538 11.0002C5.44738 11.1082 5.28237 11.2092 5.10838 11.2892C4.86838 11.4022 4.61838 11.4982 4.37038 11.5942C4.04238 11.7212 3.70838 11.8322 3.38238 11.9652C3.20638 12.0362 3.03738 12.1312 2.87338 12.2292C2.65638 12.3592 2.56938 12.5562 2.64838 12.8042C2.72338 13.0362 2.79638 13.2722 2.89138 13.4962C3.02838 13.8192 3.19638 14.1312 3.33238 14.4552C3.45538 14.7482 3.57138 15.0492 3.65738 15.3562C3.83738 15.9922 3.71938 16.5832 3.30938 17.1052C3.14638 17.3152 2.96338 17.5122 2.77438 17.6982C2.54038 17.9312 2.28538 18.1422 2.04638 18.3712C1.86138 18.5472 1.67738 18.7282 1.51438 18.9242C1.19538 19.3052 1.19538 19.4962 1.51338 19.8792C1.67538 20.0752 1.86038 20.2562 2.04538 20.4322C2.29238 20.6682 2.54938 20.8922 2.79838 21.1252C3.03138 21.3462 3.24638 21.5832 3.42038 21.8552C3.67638 22.2562 3.78338 22.6882 3.71438 23.1662C3.67038 23.4642 3.58838 23.7492 3.47238 24.0242C3.33138 24.3572 3.16938 24.6842 3.02438 25.0152C2.90838 25.2782 2.78638 25.5412 2.69638 25.8132C2.54038 26.2852 2.61438 26.4612 3.06338 26.6902C3.30938 26.8162 3.56938 26.9142 3.82838 27.0142C4.17538 27.1492 4.52938 27.2692 4.87538 27.4062C5.16438 27.5212 5.43638 27.6672 5.68238 27.8582C5.99538 28.1022 6.21038 28.4112 6.32338 28.7922C6.39938 29.0492 6.44838 29.3112 6.44638 29.5792C6.44338 29.9742 6.42838 30.3682 6.41838 30.7622C6.41237 30.9972 6.39538 31.2322 6.40138 31.4662C6.40638 31.6362 6.43038 31.8072 6.46338 31.9732C6.50238 32.1662 6.62338 32.2992 6.82338 32.3352C6.98038 32.3632 7.13938 32.3952 7.29838 32.3952C7.67038 32.3952 8.04438 32.3812 8.41738 32.3622C8.80138 32.3432 9.18337 32.3412 9.56637 32.3862C10.2624 32.4662 10.7914 32.7952 11.1364 33.4062C11.2264 33.5642 11.3094 33.7262 11.3804 33.8922C11.4764 34.1162 11.5584 34.3482 11.6454 34.5772C11.7534 34.8672 11.8524 35.1602 11.9714 35.4452C12.0454 35.6202 12.1434 35.7872 12.2424 35.9512C12.3624 36.1482 12.5464 36.2122 12.7674 36.1642C12.8814 36.1402 12.9964 36.1092 13.1044 36.0672C13.3134 35.9872 13.5194 35.8992 13.7234 35.8072C13.9954 35.6852 14.2634 35.5532 14.5354 35.4302C14.8364 35.2942 15.1464 35.1782 15.4724 35.1132C16.0084 35.0102 16.5184 35.0762 16.9674 35.4002C17.2004 35.5672 17.4214 35.7572 17.6254 35.9572C17.8704 36.1942 18.0884 36.4582 18.3234 36.7062C18.4924 36.8842 18.6644 37.0592 18.8444 37.2252C18.9374 37.3112 19.0464 37.3822 19.1544 37.4492C19.3134 37.5472 19.4804 37.5522 19.6394 37.4532C19.7564 37.3802 19.8744 37.3032 19.9754 37.2102C20.1624 37.0362 20.3404 36.8522 20.5164 36.6662C20.7134 36.4562 20.8964 36.2332 21.1024 36.0312C21.3154 35.8222 21.5354 35.6192 21.7734 35.4412C22.2554 35.0782 22.7994 34.9982 23.3834 35.1262C23.7924 35.2172 24.1714 35.3852 24.5494 35.5592C24.8794 35.7102 25.2074 35.8652 25.5404 36.0082C25.6954 36.0742 25.8614 36.1222 26.0264 36.1622C26.2444 36.2142 26.4284 36.1502 26.5544 35.9572C26.6194 35.8592 26.6864 35.7622 26.7334 35.6562C26.8304 35.4412 26.9174 35.2252 27.0014 35.0062C27.1114 34.7172 27.2034 34.4202 27.3214 34.1352C27.4314 33.8702 27.5524 33.6082 27.6954 33.3582C28.0274 32.7832 28.5394 32.4752 29.1954 32.3912C29.6004 32.3382 30.0034 32.3432 30.4094 32.3632C30.7814 32.3852 31.1554 32.3952 31.5274 32.3942C31.6864 32.3942 31.8464 32.3622 32.0014 32.3282C32.1704 32.2932 32.2874 32.1832 32.3234 32.0102C32.3534 31.8752 32.3854 31.7382 32.3854 31.6022C32.3854 31.1532 32.3674 30.7052 32.3634 30.2582C32.3614 29.9392 32.3554 29.6172 32.3794 29.2992C32.4354 28.5782 32.7664 28.0182 33.4064 27.6672C33.6764 27.5192 33.9604 27.3952 34.2474 27.2792C34.5934 27.1412 34.9494 27.0272 35.2964 26.8912C35.4944 26.8132 35.6884 26.7222 35.8714 26.6132C36.1594 26.4402 36.2154 26.2942 36.1474 25.9702C36.1264 25.8652 36.0954 25.7622 36.0554 25.6642C35.9724 25.4572 35.8834 25.2512 35.7914 25.0472C35.6644 24.7662 35.5264 24.4882 35.4014 24.2052C35.2684 23.9022 35.1604 23.5912 35.1004 23.2642C35.0114 22.7812 35.0814 22.3242 35.3494 21.9132C35.4934 21.6912 35.6644 21.4832 35.8454 21.2892C36.0484 21.0712 36.2774 20.8782 36.4944 20.6722C36.7184 20.4592 36.9474 20.2502 37.1614 20.0282C37.2714 19.9142 37.3624 19.7792 37.4484 19.6462C37.5474 19.4882 37.5474 19.3162 37.4484 19.1592C37.3634 19.0252 37.2724 18.8922 37.1624 18.7762C36.9484 18.5552 36.7194 18.3462 36.4954 18.1332C36.2784 17.9282 36.0494 17.7332 35.8464 17.5162C35.6654 17.3222 35.4944 17.1132 35.3494 16.8912C35.0814 16.4812 35.0114 16.0242 35.1004 15.5422C35.1534 15.2582 35.2384 14.9832 35.3524 14.7182C35.4754 14.4352 35.6104 14.1562 35.7364 13.8742C35.8464 13.6312 35.9634 13.3912 36.0544 13.1412C36.2934 12.4822 36.1934 12.3262 35.5914 12.0392C35.3804 11.9402 35.1574 11.8612 34.9384 11.7772C34.6004 11.6492 34.2574 11.5282 33.9204 11.3962C33.6524 11.2902 33.3994 11.1522 33.1664 10.9832C32.7894 10.7052 32.5454 10.3392 32.4434 9.88416C32.4074 9.71816 32.3764 9.54816 32.3714 9.37816C32.3594 9.01616 32.3674 8.65416 32.3674 8.29116ZM19.7104 38.8042H19.1084C19.0364 38.8782 19.0194 38.9862 18.9864 39.0832C18.2854 41.1312 17.5834 43.1782 16.8824 45.2252C16.2824 46.9812 15.6824 48.7352 15.0814 50.4902C15.0464 50.5912 15.0124 50.6932 14.9674 50.7882C14.6834 51.3852 14.2144 51.7362 13.5544 51.7972C12.8574 51.8622 12.3044 51.5962 11.9144 51.0112C11.8494 50.9142 11.7994 50.8072 11.7464 50.7022C11.0124 49.2802 10.2804 47.8582 9.54738 46.4372C9.50838 46.3612 9.47238 46.2832 9.42938 46.2102C9.31338 46.0132 9.13938 45.9362 8.91538 45.9712C8.85238 45.9812 8.79138 46.0012 8.72937 46.0182C7.33537 46.3752 5.94138 46.7332 4.54738 47.0902C4.34138 47.1452 4.13538 47.1912 3.91938 47.1972C2.69138 47.2342 1.74238 45.9022 2.33338 44.6922C2.38538 44.5882 2.44638 44.4852 2.50438 44.3852C4.51438 40.9282 6.52538 37.4712 8.53438 34.0122C8.59737 33.9032 8.67738 33.8032 8.70938 33.6532C8.60238 33.6082 8.49837 33.6352 8.39738 33.6392C8.06637 33.6502 7.73638 33.6742 7.40638 33.6742C7.18338 33.6732 6.95837 33.6532 6.73838 33.6192C5.83838 33.4792 5.29038 32.9122 5.17038 32.0122C5.11938 31.6292 5.11538 31.2462 5.13638 30.8622C5.15838 30.4572 5.16738 30.0522 5.17038 29.6472C5.17038 29.4992 5.13838 29.3502 5.11338 29.2052C5.08638 29.0502 4.99838 28.9262 4.86838 28.8442C4.73338 28.7592 4.59538 28.6742 4.44838 28.6132C4.12338 28.4812 3.79038 28.3662 3.46338 28.2372C3.14638 28.1122 2.82938 27.9862 2.51938 27.8442C2.25638 27.7242 2.01938 27.5582 1.81838 27.3472C1.44938 26.9592 1.30238 26.4982 1.36238 25.9692C1.39938 25.6482 1.49038 25.3402 1.61638 25.0462C1.75538 24.7232 1.90838 24.4062 2.05238 24.0852C2.14438 23.8812 2.23838 23.6772 2.31938 23.4692C2.37038 23.3422 2.39838 23.2032 2.43838 23.0702C2.49738 22.8712 2.45738 22.6862 2.33338 22.5262C2.20438 22.3572 2.06338 22.1952 1.91338 22.0462C1.69238 21.8292 1.45338 21.6322 1.23138 21.4162C0.995375 21.1872 0.763375 20.9502 0.541375 20.7062C0.375375 20.5242 0.248375 20.3132 0.149375 20.0862C-0.0496248 19.6312 -0.0496248 19.1762 0.148375 18.7212C0.247375 18.4942 0.373375 18.2832 0.539375 18.1012C0.769375 17.8502 1.00838 17.6062 1.25338 17.3682C1.48138 17.1452 1.72838 16.9382 1.95638 16.7152C2.09238 16.5802 2.21638 16.4332 2.33238 16.2802C2.45438 16.1192 2.49938 15.9362 2.43838 15.7352C2.37838 15.5422 2.32638 15.3462 2.24938 15.1592C2.13438 14.8842 1.99938 14.6182 1.87738 14.3462C1.76838 14.1022 1.66038 13.8582 1.56038 13.6112C1.45938 13.3642 1.39438 13.1052 1.36338 12.8392C1.30138 12.2972 1.45438 11.8262 1.83838 11.4382C2.06638 11.2052 2.33738 11.0322 2.63038 10.9022C2.95238 10.7622 3.28238 10.6392 3.61038 10.5122C3.83938 10.4242 4.07037 10.3452 4.29938 10.2562C4.40938 10.2142 4.51338 10.1592 4.62138 10.1132C5.00038 9.95316 5.17137 9.65816 5.16838 9.25616C5.16437 8.82916 5.16038 8.40216 5.13938 7.97816C5.12138 7.60316 5.11138 7.23216 5.16438 6.85916C5.17938 6.75416 5.19738 6.64916 5.22238 6.54616C5.40738 5.77516 5.90738 5.34116 6.67138 5.19316C7.20038 5.09016 7.73338 5.12716 8.26737 5.15416C8.54338 5.16816 8.82038 5.17816 9.09838 5.18016C9.22538 5.18016 9.35238 5.15316 9.47937 5.14116C9.73438 5.11616 9.91738 4.98116 10.0344 4.75916C10.1274 4.58016 10.2174 4.39816 10.2914 4.20916C10.4234 3.87116 10.5354 3.52616 10.6674 3.19016C10.7654 2.94116 10.8694 2.69516 10.9934 2.46116C11.0864 2.28116 11.2004 2.10916 11.3304 1.95716C11.7514 1.45916 12.2954 1.27716 12.9354 1.37616C13.2324 1.42216 13.5174 1.51316 13.7924 1.63216C14.0754 1.75416 14.3534 1.89016 14.6364 2.01616C14.8794 2.12516 15.1214 2.23516 15.3694 2.33316C15.4974 2.38416 15.6334 2.41616 15.7694 2.44316C15.9674 2.48416 16.1524 2.44416 16.3104 2.31416C16.4584 2.19116 16.6064 2.06816 16.7394 1.93116C16.9624 1.70116 17.1694 1.45616 17.3924 1.22716C17.6144 0.998164 17.8384 0.768164 18.0804 0.559164C18.2394 0.420164 18.4224 0.302164 18.6094 0.203164C19.1394 -0.0738365 19.6744 -0.0628365 20.2064 0.207164C20.4934 0.354164 20.7464 0.551164 20.9734 0.777164C21.2064 1.01316 21.4294 1.25716 21.6564 1.49816C21.8244 1.67516 21.9884 1.85816 22.1614 2.03116C22.2674 2.13716 22.3854 2.22916 22.5024 2.32016C22.6534 2.44116 22.8274 2.48316 23.0144 2.44516C23.1604 2.41616 23.3084 2.38316 23.4444 2.32716C23.7314 2.21216 24.0104 2.07816 24.2934 1.95516C24.6354 1.80716 24.9754 1.65116 25.3234 1.51616C25.6024 1.40816 25.8954 1.34916 26.1984 1.35116C26.6344 1.35616 27.0104 1.50616 27.3284 1.80416C27.5404 2.00316 27.7114 2.23616 27.8314 2.49916C27.9904 2.84916 28.1304 3.20516 28.2714 3.56316C28.3864 3.85016 28.4834 4.14316 28.6014 4.42916C28.6614 4.57516 28.7454 4.71416 28.8284 4.85116C28.9214 5.00416 29.0634 5.09816 29.2414 5.12516C29.3984 5.15016 29.5584 5.17716 29.7174 5.18016C29.9944 5.18116 30.2714 5.16716 30.5484 5.15316C31.0594 5.12816 31.5714 5.09416 32.0804 5.18616C32.1534 5.19916 32.2264 5.21516 32.2984 5.23316C33.0094 5.41916 33.4284 5.88216 33.5934 6.59016C33.6514 6.84016 33.6734 7.09516 33.6674 7.35216C33.6584 7.80016 33.6364 8.24716 33.6304 8.69516C33.6264 8.94016 33.6394 9.18516 33.6534 9.43016C33.6704 9.70716 33.8054 9.91616 34.0534 10.0422C34.2444 10.1372 34.4364 10.2322 34.6344 10.3082C34.9714 10.4412 35.3154 10.5552 35.6544 10.6842C35.8534 10.7612 36.0504 10.8442 36.2404 10.9402C36.4014 11.0202 36.5594 11.1122 36.7064 11.2182C37.3354 11.6732 37.5494 12.2932 37.4084 13.0442C37.3464 13.3712 37.2284 13.6802 37.0924 13.9822C36.9414 14.3122 36.7784 14.6372 36.6344 14.9692C36.5364 15.1922 36.4544 15.4252 36.3794 15.6582C36.2974 15.9082 36.3374 16.1472 36.5154 16.3462C36.6994 16.5532 36.8894 16.7552 37.0884 16.9472C37.3794 17.2302 37.6904 17.4922 37.9734 17.7802C38.1654 17.9792 38.3454 18.1942 38.4944 18.4262C38.9074 19.0732 38.8994 19.7322 38.4944 20.3852C38.3254 20.6592 38.1144 20.8992 37.8814 21.1212C37.6434 21.3492 37.3934 21.5662 37.1544 21.7952C36.9614 21.9802 36.7744 22.1702 36.5894 22.3612C36.3434 22.6152 36.2774 22.9122 36.4054 23.2452C36.5014 23.4942 36.5964 23.7422 36.7034 23.9862C36.8394 24.2992 36.9994 24.6022 37.1274 24.9182C37.2314 25.1732 37.3264 25.4362 37.3894 25.7032C37.5814 26.5102 37.3264 27.1552 36.6494 27.6272C36.3944 27.8052 36.1174 27.9412 35.8274 28.0532C35.4894 28.1812 35.1454 28.2982 34.8074 28.4302C34.5694 28.5232 34.3364 28.6272 34.1044 28.7332C33.8174 28.8662 33.6624 29.0952 33.6494 29.4122C33.6394 29.6572 33.6274 29.9012 33.6314 30.1472C33.6384 30.5842 33.6664 31.0222 33.6654 31.4582C33.6644 31.7022 33.6414 31.9502 33.5934 32.1892C33.4364 32.9742 32.9474 33.4412 32.1684 33.6022C31.9514 33.6472 31.7244 33.6692 31.5024 33.6722C31.1504 33.6752 30.7984 33.6542 30.4474 33.6412C30.3334 33.6362 30.2184 33.6222 30.0874 33.6362C30.1094 33.7792 30.1864 33.8712 30.2434 33.9702C30.9444 35.1782 31.6464 36.3862 32.3484 37.5932C33.6724 39.8712 34.9964 42.1482 36.3214 44.4252C36.4674 44.6752 36.5874 44.9322 36.6324 45.2242C36.7784 46.1792 36.0224 47.1252 35.0594 47.1922C34.7894 47.2112 34.5304 47.1632 34.2704 47.0972C32.8774 46.7362 31.4834 46.3792 30.0894 46.0212C30.0274 46.0052 29.9664 45.9832 29.9034 45.9742C29.6534 45.9332 29.4974 46.0062 29.3664 46.2232C29.3224 46.2962 29.2854 46.3732 29.2464 46.4492C28.5194 47.8612 27.7924 49.2742 27.0644 50.6882C27.0154 50.7812 26.9714 50.8802 26.9144 50.9692C26.5304 51.5732 25.9774 51.8582 25.2644 51.7982C24.5774 51.7392 24.0964 51.3742 23.8154 50.7472C23.7584 50.6212 23.7194 50.4862 23.6744 50.3552C22.3914 46.6032 21.1074 42.8522 19.8234 39.1002C19.7894 39.0002 19.7494 38.9032 19.7104 38.8042Z" fill="#187537" />
                <path d="M19.3989 29.8209C25.2109 29.8009 29.8079 25.0939 29.8179 19.4209C29.8289 13.7409 25.2389 8.98689 19.4049 8.98689C13.4769 8.98789 8.99494 13.8419 8.98494 19.3829C8.97494 24.9509 13.4769 29.7939 19.3989 29.8209ZM19.4019 31.0959C12.7709 31.0629 7.70994 25.6699 7.71094 19.4019C7.71194 13.0659 12.8519 7.71489 19.4009 7.71289C25.8759 7.71089 31.1069 12.9769 31.0919 19.4329C31.0759 25.7919 25.9369 31.0669 19.4019 31.0959Z" fill="#187537" />
                <path d="M17.9464 20.6403C17.8654 20.5643 17.8104 20.5153 17.7584 20.4633C17.0864 19.7913 16.4164 19.1203 15.7434 18.4503C15.6614 18.3673 15.5784 18.2833 15.4844 18.2133C15.0914 17.9243 14.5654 17.9253 14.1674 18.2083C13.7834 18.4833 13.6154 18.9673 13.7384 19.4263C13.8014 19.6623 13.9434 19.8423 14.1124 20.0113C15.0934 20.9903 16.0734 21.9713 17.0544 22.9513C17.1074 23.0033 17.1594 23.0593 17.2164 23.1063C17.6404 23.4603 18.2304 23.4653 18.6594 23.1193C18.7334 23.0583 18.8004 22.9893 18.8694 22.9213C20.5814 21.2083 22.2934 19.4973 24.0054 17.7853C24.0804 17.7083 24.1574 17.6343 24.2224 17.5493C24.4664 17.2293 24.5224 16.8693 24.3944 16.4923C24.1404 15.7443 23.2204 15.4903 22.6134 15.9943C22.5314 16.0623 22.4584 16.1413 22.3824 16.2153C20.9944 17.6033 19.6064 18.9923 18.2184 20.3783C18.1364 20.4613 18.0514 20.5393 17.9464 20.6403ZM19.3984 29.8213C13.4764 29.7933 8.97439 24.9513 8.98439 19.3823C8.99439 13.8423 13.4764 8.9883 19.4044 8.9873C25.2384 8.9873 29.8284 13.7413 29.8184 19.4203C29.8074 25.0943 25.2114 29.8013 19.3984 29.8213Z" fill="#EF6D0C" />
                <path d="M17.9469 20.6404C18.0519 20.5394 18.137 20.4614 18.2189 20.3784C19.6069 18.9924 20.9949 17.6034 22.3829 16.2154C22.459 16.1414 22.5319 16.0624 22.6139 15.9944C23.221 15.4904 24.141 15.7444 24.3949 16.4924C24.523 16.8694 24.467 17.2294 24.2229 17.5494C24.158 17.6344 24.0809 17.7084 24.0059 17.7854C22.294 19.4974 20.5819 21.2084 18.8699 22.9214C18.801 22.9894 18.7339 23.0584 18.6599 23.1194C18.2309 23.4654 17.6409 23.4604 17.2169 23.1064C17.1599 23.0594 17.1079 23.0034 17.0549 22.9514C16.0739 21.9714 15.0939 20.9904 14.1129 20.0114C13.9439 19.8424 13.8019 19.6624 13.7389 19.4264C13.6159 18.9674 13.7839 18.4834 14.1679 18.2084C14.5659 17.9254 15.0919 17.9244 15.4849 18.2134C15.5789 18.2834 15.6619 18.3674 15.7439 18.4504C16.4169 19.1204 17.0869 19.7914 17.7589 20.4634C17.8109 20.5154 17.8659 20.5644 17.9469 20.6404Z" fill="#EFE9E6" />
              </svg>
            </div>
            <h3>Advanced Technology Dehydrated Potato Processing Line</h3>
            <p>Our plant is equipped with advanced, fully automated dehydration systems designed to preserve the natural quality of potatoes. Using precision-controlled processing, the cooked potato mash is uniformly spread and gently dehydrated under controlled temperatures to retain texture, taste, and nutritional value.</p>
          </div>
          <div class="rgt_bx">
            <div id="manufacturingTechnologyCarousel" class="carousel slide manufacturing-technology-carousel"
              data-bs-ride="carousel" data-bs-interval="3500">
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <div class="img_bx">
                    <img src="{{ asset('images/maf-tech-01.png') }}" class="img-fluid" alt="Advanced manufacturing technology" />
                  </div>
                </div>
                <div class="carousel-item">
                  <div class="img_bx">
                    <img src="{{ asset('images/maf-tech-02.png') }}" class="img-fluid" alt="Potato processing technology" />
                  </div>
                </div>
                <div class="carousel-item">
                  <div class="img_bx">
                    <img src="{{ asset('images/maf-tech-03.png') }}" class="img-fluid" alt="GoodRich potato processing plant" />
                  </div>
                </div>
              </div>

           

              <div class="carousel-indicators manufacturing-technology-indicators">
                <button type="button" data-bs-target="#manufacturingTechnologyCarousel" data-bs-slide-to="0"
                  class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#manufacturingTechnologyCarousel" data-bs-slide-to="1"
                  aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#manufacturingTechnologyCarousel" data-bs-slide-to="2"
                  aria-label="Slide 3"></button>
              </div>
            </div>
          </div>
        </div>
  </div>
</section>
  <section class="premium_sect">
    <div class="container">
     <div class="row mb-5">
        <div class="col-md-12 col-lg-12 col-sm-12">
          <h4 class="bill light-greens">Premium</h4>
          <h3>PROCESSING POTATOES FOR  Global Standards with  Precision & CONSISTENCY</h3>
          <p>At Goodrich Cereals, manufacturing is elevated to an art of precision and a science of perfection.
            Every process is thoughtfully engineered, seamlessly integrating advanced technology, refined
            expertise, and uncompromising quality standards to deliver products that meet global
            expectations—consistently and flawlessly.</p>
        </div>
      
      </div> 
      <div class="row mb-5">
        <div class="col-md-12 col-lg-6 col-sm-12">
          <div class="primeum_yellow_card">
            <img src="{{ asset('images/potato-plant.png') }}" class="img-fluid" style="height: 335px; object-fit: cover;border-radius: 20px;">
          </div>
        </div>
        <div class="col-md-12 col-lg-6 col-sm-12">
          <h4 class="bill light-greens">All in House</h4>
          <h3>Goodrich Group OFfers an <br> integrated plant ecosystem</h3>
          <p>Goodrich Group leverages a dedicated team of experts to research and source the world's finest
            machinery, enabling the development of an integrated plant ecosystem that ensures consistent,
            high-quality production at its ultra-modern facility in Karnal (Haryana).</p>
        </div>
      </div>
    </div>
  </section>

  <section class="premium_born_sect">
    <img src="{{ asset('images/potato-field-n.png') }}" class="img-fluid premium_born_img" />
    <div class="premium_top_text">
      <h3>Where premium potatoes are born</h3>
      <p>Because when the source is right, everything that follows is better.</p>
      <button type="button" class="btn-yellow">Sustainability and Our Farms</button>
    </div>
    <div class="premium_bt_text">
      <p>At Goodrich Cereals, we partner with dedicated contract farmers to cultivate potatoes in carefully
        selected soil and climate conditions. Backed by our experience and guided farming practices, we ensure
        every harvest meets our standards for quality, consistency, and sustainability.</p>
    </div>
    <div class="prouct_quality_text">
      <img src="{{ asset('images/potato-field-a.png') }}" width="50" class="img-fluid">
      <img src="{{ asset('images/potato-field-b.png') }}" width="50" class="img-fluid">
      <img src="{{ asset('images/potato-field-c.png') }}" width="60" class="img-fluid">
    </div>
  </section>

  <!-- <section class="facilities_sect state-bg">
    <div class="container">
      <h3 class="heading_title">State-of-<span class="lined-italic">the-art</span> facilities Advanced Technology</h3>
      <div class="facilities_wrapp">
        <div class="facilities_lft">
          <img src="{{ asset('images/batch.png') }}" class="img-fluid" />
          <h3>Advanced Technology Dehydrated Potato Processing Line</h3>
          <p>Our plant is equipped with advanced, fully automated dehydration systems designed to preserve the
            natural quality of potatoes. Using precision-controlled processing, the cooked potato mash is
            uniformly spread and gently dehydrated under controlled temperatures to retain texture, taste, and
            nutritional value.</p>
        </div>
        <div class="facilities_rgt">
          <div id="facilitiesCarousel" class="carousel slide facilities-carousel" data-bs-ride="carousel">
            <div class="carousel-inner">
              @for($i = 0; $i < 7; $i++)
              <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                <img src="{{ asset('images/technology.png') }}" class="img-fluid" />
              </div>
              @endfor
            </div>
            <div class="carousel-indicators facilities-carousel-indicators">
              @for($i = 0; $i < 7; $i++)
              <button type="button" data-bs-target="#facilitiesCarousel" data-bs-slide-to="{{ $i }}"
                @class(['active' => $i === 0]) aria-label="Slide {{ $i + 1 }}"></button>
              @endfor
            </div>
          </div>
        </div>
      </div>
    </div>
  </section> -->

  <section class="how-made_sect">
    <div class="jw_made_wrap">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-3 col-md-6 col-sm-12">
            <h3 class="heading_title mt-7">How It's Made</h3>
            <p class="sab_title">From Farm to Flake</p>
            <div class="card_hw_md mt-175">
              <h4>Then</h4>
              <div class="hw_md_img">
                <img src="{{ asset('images/made-5.png') }}" />
                <h3>WASHED to Perfection</h3>
              </div>
              <p>Every potato is thoroughly cleaned and prepared to preserve its natural quality and freshness.</p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-12 d-none d-lg-block">
            <div class="hw_mdt_img mt-3 potato-journey" data-potato-journey>
              {{-- no-animate: keeps script.js's delayed fade-in off these, so the stage cross-fades follow the scroll exactly --}}
              <img src="{{ asset('images/made-2.png') }}" class="img_bx potato-journey__static no-animate"/>
              <img src="{{ asset('images/potato-stage-1.png') }}" class="potato-journey__stop no-animate" style="left:61%;top:16.3%" alt="">
              <img src="{{ asset('images/potato-stage-2.png') }}" class="potato-journey__stop no-animate" style="left:59.2%;top:48.1%;animation-delay:-1.2s" alt="">
              <img src="{{ asset('images/potato-stage-3.png') }}" class="potato-journey__stop no-animate" style="left:53.1%;top:81.3%;animation-delay:-2.4s" alt="">
              <div class="potato-journey__potato" aria-hidden="true">
                <img src="{{ asset('images/potato-stage-1.png') }}" class="no-animate" alt="">
                <img src="{{ asset('images/potato-stage-2.png') }}" class="no-animate" alt="">
                <img src="{{ asset('images/potato-stage-3.png') }}" class="no-animate" alt="">
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card_hw_md mt-50">
              <h4>Goodness Starts With</h4>
              <div class="hw_md_img">
                <img src="{{ asset('images/made-6.png') }}" />
                <h3 class="title-2">Sourced with Care</h3>
              </div>
              <p>We work closely with trusted farming networks to ensure only the best potatoes make it into
                our process.</p>
            </div>
            <div class="card_hw_md mt-50">
              <h4>The Real Game</h4>
              <div class="hw_md_img">
                <img src="{{ asset('images/made-7.png') }}" />
                <h3 class="title-3">Dehydrated with Precision</h3>
              </div>
              <p>We work closely with trusted farming networks to ensure only the best potatoes make it into
                our process.</p>
            </div>
           
          </div>
        </div>
        <div class="jw_made_bm">
          <div class="jw_made_bm_cont">
            <div class="jw_made_bm_bx">
              <h4>Voila !!</h4>
              <p>The Perfecto</p>
            </div>
            <img src="{{ asset('images/made-4.png') }}" class="img_bm"/>
             <div class="jw_made_bm_bx-2">
              <h3 class="heading_title">Home Made Taste <br> mashed potato</h3>
              <h4 class="btm_subtabtile">Ready in Minutes</h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="manfi_sect">
    <img src="{{ asset('images/bg_green.png') }}" class="bg_img" />
    <div class="manfig_wrap">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-10 col-md-12">
            <div  class="facilities-carousel" >
            
              
                <div class="carousel-item">
                  <div class="manfig_card">
                    <div class="manfig_img">
                      <img src="{{ asset('images/soler-banner.png') }}" class="img-fluid" />
                    </div>
                    <div class="manfig_cont">
                      <div class="tp_bx">
                        <h3>Sustainable <br> Manufacturing Practices</h3>
                        <p>We believe manufacturing excellence must go hand-in-hand 
with environmental responsibility.</p>
                      </div>
                      <div class="mdt_bx">
                        <h3>Solar Energy Integration</h3>
                        <p>Powering Sustainable Manufacturing</p>
                        <p>At Goodrich, sustainability is embedded into the core of our 
operations. Our integration of solar energy across the 
manufacturing ecosystem reflects a conscious shift 
towards cleaner, renewable power—significantly reducing 
our environmental impact while maintaining high 
production efficiency.</p>
                     
                      </div>
                    </div>
                  </div>
                </div>
               
             
             
            </div>
          </div>
        </div>
        <div class="manfi_sect_wrap">
          <h3>Responsible Production for a Better Future</h3>
          <ul>
            <li><a href="#">Sustainable Manufacturing Practices</a></li>
            <li><a href="#">Quality &amp; Hygiene Assurance</a></li>
            <li><a href="#">End-to-End Processing Excellence</a></li>
            <li><a href="#">Precision at Every Stage</a></li>
            <li><a href="#">ACE QUALITY ALWAYS</a></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- <section class="features_recip_sect">
    <div class="container">
      <h3 class="heading_title">Latest ideas AND FEATURED RECIPES</h3>
      <div class="row justify-content-between">
        <div class="col-lg-6 col-md-12">
          <img src="{{ asset('images/field.png') }}" class="img-fluid" />
        </div>
        <div class="col-lg-4 col-md-12">
          <div class="features_recip_list">
            @for($i = 0; $i < 3; $i++)
            <div class="features_recip_card">
              <div class="img_bx">
                <img src="{{ asset('images/field.png') }}" class="img-fluid" />
              </div>
              <div class="features_recip_cont">
                <p>April, 16, 2026</p>
                <h3>Potato Flakes in Modern Baking: Improving Texture, Shelf Life &amp; Dough Performance</h3>
              </div>
            </div>
            @endfor
          </div>
        </div>
      </div>
    </div>
  </section> -->
</div>
@endsection

@push('scripts')
<script>
  (function () {
    const player = document.querySelector('[data-video-player]');
    if (!player) return;

    const video = player.querySelector('video');
    const muteButton = player.querySelector('.video-banner-mute');

    function updateMuteButton() {
      muteButton.textContent = video.muted ? 'Unmute' : 'Mute';
      muteButton.setAttribute('aria-label', video.muted ? 'Unmute video' : 'Mute video');
      muteButton.setAttribute('aria-pressed', String(!video.muted));
    }

    muteButton.addEventListener('click', () => {
      video.muted = !video.muted;
      updateMuteButton();
    });

  })();

  // How It's Made: as the page scrolls, the potato moves down through stages 1-3 (dirty -> washed ->
  // dehydrated), cross-fading at each stop, then shrinks into the pack, which bounces when it lands.
  (function () {
    const box = document.querySelector('[data-potato-journey]');
    const pack = document.querySelector('.jw_made_bm_cont .img_bm');
    if (!box || !pack || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const potato = box.querySelector('.potato-journey__potato');
    const layers = potato.querySelectorAll('img');
    const stops = box.querySelectorAll('.potato-journey__stop');
    const STAGES = [[0.61, 0.163], [0.592, 0.481], [0.531, 0.813]]; // potato centres within made-2.png
    const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
    const range = (v, a, b) => clamp((v - a) / (b - a));
    const ease = t => t * t * (3 - 2 * t);
    let packed = false;

    box.classList.add('is-animated');

    function update() {
      if (!box.offsetParent) return; // the potato column is hidden below lg
      const r = box.getBoundingClientRect();
      const p = pack.getBoundingClientRect();
      const size = potato.offsetWidth;
      const pts = STAGES.map(([x, y]) => [x * r.width, y * r.height]);
      pts.push([p.left + p.width * 0.5 - r.left, p.top + p.height * 0.38 - r.top]); // mouth of the pack

      // The potato follows a line just below the middle of the screen, kept on its path.
      const y = clamp(window.innerHeight * 0.55 - r.top, pts[0][1], pts[3][1]);
      let i = 0;
      while (i < 2 && y > pts[i + 1][1]) i++;
      const t = range(y, pts[i][1], pts[i + 1][1]);
      const x = pts[i][0] + (pts[i + 1][0] - pts[i][0]) * ease(t);

      const opacity = [0, 0, 0];
      if (i < 2) {
        const f = ease(range(t, 0.35, 0.85));
        opacity[i] = 1 - f;
        opacity[i + 1] = f;
      } else {
        opacity[2] = 1;
      }
      layers.forEach((layer, k) => { layer.style.opacity = opacity[k]; });

      let rotate = 0, scale = 1, alpha = 1;
      if (i === 0) rotate = Math.sin(t * Math.PI * 4) * 8;  // tumbling in the wash
      if (i === 1) rotate = -Math.sin(t * Math.PI) * 15;
      if (i === 2) {
        rotate = ease(t) * 180;
        scale = 1 - 0.6 * ease(range(t, 0.5, 1));
        alpha = 1 - range(t, 0.88, 1);
      }
      potato.style.opacity = alpha;
      potato.style.transform = `translate(${x - size / 2}px, ${y - size / 2}px) rotate(${rotate}deg) scale(${scale})`;

      stops.forEach((stop, k) => stop.classList.toggle('is-occupied', Math.abs(y - pts[k][1]) < size * 0.45));

      if (i === 2 && t >= 0.98 && !packed) {
        packed = true;
        pack.classList.add('is-packed');
      } else if (packed && (i < 2 || t < 0.85)) {
        packed = false; // scrolled back up: replay the bounce next time
        pack.classList.remove('is-packed');
      }
    }

    let ticking = false;
    window.addEventListener('scroll', () => {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(() => { update(); ticking = false; });
    }, { passive: true });
    window.addEventListener('resize', update, { passive: true });
    window.addEventListener('load', update);
    update();
  })();
</script>
@endpush
