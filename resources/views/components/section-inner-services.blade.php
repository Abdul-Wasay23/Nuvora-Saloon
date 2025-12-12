@php
$services = \App\Models\Service::all();
@endphp

<section class="categ-sec sec">
  <div class="container">
    <div class="row justify-content-center">
        @if($services->isEmpty())
            <div class="col-12 text-center mt-4">
                <h2 class="text-muted">Nothing to show now</h2>
            </div>
        @else
            @foreach($services as $service)
            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-10 col-12">
                <div class="categ-card">
                    <div class="categ-card-image">
                        <a href="#">
                        <img src="{{ $service->image ? asset('storage/'.$service->image) : asset('images/default-image.png') }}" 
                         alt="{{ $service->title }}">
                        </a>
                    </div>
                    <div class="categ-card-text">
                        <h4>{{ $service->title }}</h4>
                        <p>{{ $service->description }}</p>
                        <a href="{{ url('/service-detail') }}" class="theme-btn">View Detail</a>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
    </div>

    @if($services->isNotEmpty())
    <div class="service-book-btn mt-4 text-center">
        <a href="{{ url('/appointment') }}" class="theme-btn">Book Any Service Now</a>
    </div>
    @endif
  </div>
</section>
