import './bootstrap';
import Swal from 'sweetalert2';
import './custom';


// Optional: global setups like CSRF
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }
});
