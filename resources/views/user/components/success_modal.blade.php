
@php
    $sessionShow = session('showPaymentSuccessModal') ?? false;
    $sessionMessage = session('message') ?? null;
    $sessionWhatsapp = session('whatsappGroupLink') ?? null;
@endphp

<div id="paymentSuccessModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
  <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md text-center">
    <img src="https://safalbrain.com/public/assets/images/cong.png" alt="Congratulations" class="mx-auto mb-4 w-24 h-24" />
    <p id="paymentSuccessMessage" class="mb-4">
      {{ $sessionMessage ?? 'Your registration has been completed successfully!' }}
    </p>
    <h5 class="bold-and-styled mb-3">Join our WhatsApp Community to confirm your booking.</h5>

    <a href="{{ $sessionWhatsapp ?? '#' }}" id="whatsappJoinBtn" target="_blank"
       class="block w-full inline-block bg-[#1dc5bc] text-white py-2 rounded mb-4 hover:opacity-95">
       Click here To Join WhatsApp সফল BRAIN Community.
    </a>

    <div class="flex justify-end space-x-3">
      <a href="{{ route('home') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Back to Home</a>
      <button id="paymentModalClose" type="button" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Close</button>
    </div>
  </div>
</div>

<script>
  // global function to show modal with data
  window.showPaymentSuccessModal = function(options = {}) {
    options = options || {};
    var message = options.message || document.getElementById('paymentSuccessMessage').innerText;
    var whatsapp = options.whatsapp_link || document.getElementById('whatsappJoinBtn').getAttribute('href') || '#';
    var autoCloseMs = options.autoCloseMs || 30000;
    var redirectAfterClose = options.redirectAfterClose || null;

    document.getElementById('paymentSuccessMessage').innerText = message;
    document.getElementById('whatsappJoinBtn').setAttribute('href', whatsapp);

    // show modal
    var modal = document.getElementById('paymentSuccessModal');
    modal.classList.remove('hidden');

    // bind close button
    document.getElementById('paymentModalClose').onclick = function() {
        modal.classList.add('hidden');
        if (redirectAfterClose) window.location.href = redirectAfterClose;
    };

    // auto close
    if (autoCloseMs) {
        setTimeout(function() {
            modal.classList.add('hidden');
            if (redirectAfterClose) window.location.href = redirectAfterClose;
        }, autoCloseMs);
    }
  };

  // If backend set session flash, auto-open modal on page load
  @if($sessionShow)
    document.addEventListener('DOMContentLoaded', function() {
        window.showPaymentSuccessModal({
           message: @json($sessionMessage),
           whatsapp_link: @json($sessionWhatsapp),
           autoCloseMs: 30000,
           redirectAfterClose: "{{ route('home') }}"
        });
    });
  @endif
</script>
