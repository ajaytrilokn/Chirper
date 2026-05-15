<x-layout>
    <x-slot:title>
        Welcome to Chirper
    </x-slot:title>
    <div class="page-content">
    <div class="container" style="max-width: 660px; margin-top: 40px;">
     {{-- <div class="container">
        <h1>{{ $welcome }}</h1>
        <p>{{ $description }}</p>
     </div> --}}
    <h5 class="section-title">Latest Chirps</h5>

    <!-- Compose Box -->
    <div class="chirp-card">
      <textarea class="chirp-textarea" placeholder="What's on your mind?"></textarea>
      <div class="clearfix">
        <button class="btn btn-chirp">Chirp</button>
      </div>
    </div>

    <!-- Chirp Post -->
    <div class="post-item">
      <div class="avatar">JC</div>
      <div>
        <div>
          <span class="post-author">Josh Cirre</span>
          <span class="post-time">· 2 minutes ago</span>
        </div>
        <p class="post-content">First one!</p>
      </div>
    </div>

  </div></div>
</x-layout>