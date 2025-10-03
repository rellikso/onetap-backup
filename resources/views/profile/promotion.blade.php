@extends('profile.layouts.profile')

@section('content')
    <div class="promotion">
      <div class="promotion__banner">
        <picture>
          <source srcset="{{ asset_versioned('/assets/img/promotion-banner-mobile.png') }}" media="(max-width: 576px)">
          <img src="{{ asset_versioned('/assets/img/promotion-banner.png') }}" alt="banner" class="promotion__banner-image">
        </picture>
        <div class="promotion__banner-content">
          <h2 class="promotion__banner-title">-30% на тариф One tap Premium</h2>
          <div class="promotion__banner-timer">
            <p>до кінця акції залишилось</p>
            <span>12:30:03</span>
          </div>
          <a href="#" class="promotion__banner-button button__black">Отримати Premium</a>
        </div>
        <div class="promotion__banner-label">
          <p>SPECIAL OFFER</p>
        </div>
      </div>
      <div class="promotion__block">
        <div class="promotion__block-item">
          <div class="promotion__block-image"><img src="{{ asset_versioned('/assets/img/promotion-image.png') }}" alt="promotion-image"></div>
          <div class="promotion__block-text">
            <h3 class="promotion__block-title">При оплаті тарифу за 6 місяців отримуйте 1 місяць у подарунок  </h3>
            <p class="promotion__block-subtitle">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut accumsan mi eu scelerisque eleifend. Nunc a eleifend massa, non consequat lectus.</p>
            <p class="promotion__block-subtitle">Nulla venenatis odio in lacus volutpat, et feugiat lectus mollis. Donec quis libero sit amet elit euismod porta. Nulla facilisi. Mauris quis placerat mauris.</p>
            <span class="promotion__block-strong">*aliquam vitae pretium enim.</span>
            <a href="#" class="promotion__block-button button__black">Сплатити</a>
            <div class="promotion__block-label">
              <p>до 24.07.2024</p>
            </div>
          </div>
        </div>
        <div class="promotion__block-item">
          <div class="promotion__block-image"><img src="{{ asset_versioned('/assets/img/promotion-image.png') }}" alt="promotion-image"></div>
          <div class="promotion__block-text">
            <h3 class="promotion__block-title">При оплаті тарифу за 6 місяців отримуйте 1 місяць у подарунок  </h3>
            <p class="promotion__block-subtitle">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut accumsan mi eu scelerisque eleifend. Nunc a eleifend massa, non consequat lectus.</p>
            <p class="promotion__block-subtitle">Nulla venenatis odio in lacus volutpat, et feugiat lectus mollis. Donec quis libero sit amet elit euismod porta. Nulla facilisi. Mauris quis placerat mauris.</p>
            <span class="promotion__block-strong">*aliquam vitae pretium enim.</span>
            <a href="#" class="promotion__block-button button__black">Сплатити</a>
            <div class="promotion__block-label">
              <p>до 24.07.2024</p>
            </div>
          </div>
        </div>
        <div class="promotion__block-item">
          <div class="promotion__block-image"><img src="{{ asset_versioned('/assets/img/promotion-image.png') }}" alt="promotion-image"></div>
          <div class="promotion__block-text">
            <h3 class="promotion__block-title">При оплаті тарифу за 6 місяців отримуйте 1 місяць у подарунок  </h3>
            <p class="promotion__block-subtitle">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut accumsan mi eu scelerisque eleifend. Nunc a eleifend massa, non consequat lectus.</p>
            <p class="promotion__block-subtitle">Nulla venenatis odio in lacus volutpat, et feugiat lectus mollis. Donec quis libero sit amet elit euismod porta. Nulla facilisi. Mauris quis placerat mauris.</p>
            <span class="promotion__block-strong">*aliquam vitae pretium enim.</span>
            <a href="#" class="promotion__block-button button__black">Сплатити</a>
            <div class="promotion__block-label">
              <p>до 24.07.2024</p>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection
