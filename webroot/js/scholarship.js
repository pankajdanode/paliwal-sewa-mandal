

  flatpickr("#dateofbirth", {
    dateFormat: "d-m-Y", // Example format: 2025-05-20
  }); 

   
  (() => {
    'use strict';
    

    const scholarshipform = document.querySelectorAll('#scholarshipform');
    Array.from(scholarshipform).forEach(form => {
      form.addEventListener('submit', event => {
        event.preventDefault();
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
          // Bootstrap validation class
          form.classList.add('was-validated');

          // Find the first invalid field
          const firstInvalid = form.querySelector(':invalid');
          if (firstInvalid) {
            // Scroll to the first invalid element smoothly
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });

            // Optional: highlight the field (visually if needed)
            firstInvalid.focus({ preventScroll: true }); // focus but don't scroll again
          }

          // Show SweetAlert in Hindi
          Swal.fire({
            icon: 'error',
            title: 'कृपया सभी आवश्यक फ़ील्ड भरें',
            text: 'फ़ॉर्म को सबमिट करने से पहले सभी ज़रूरी जानकारी भरना आवश्यक है।',
            confirmButtonText: 'ठीक है',
            customClass: {
              confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
          });
          
        }else{          

          Swal.fire({
            title: 'क्या आप सुनिश्चित हैं?',
            text: 'क्या आप वाकई यह सभी स्कॉलरशिप आवेदन विवरण सबमिट करना चाहते हैं?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'हाँ, सबमिट करें!',
            cancelButtonText: 'रद्द करें',
            customClass: {
              confirmButton: 'btn btn-success me-2',
              cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
          }).then((result) => {
            if (result.isConfirmed) {              
              form.submit();
              //window.location.href = `/users/clear-parichay-patra/`;

              //return;
            }
          });
        }

        form.classList.add('was-validated');
      }, false);
    });

    

    
    //const upjatis = <?php echo json_encode($upjatisHindi);?>;

    document.getElementById('Gotra').addEventListener('change', function () {
      const gotraId = this.value;
      const upjatiSelect = document.getElementById('upjati');

      // Clear existing options
      upjatiSelect.innerHTML = '<option value=""> -- उपजाती चुनें * -- </option>';

      // Populate new options
      if (upjatis[gotraId]) {
        Object.keys(upjatis[gotraId]).forEach(sub => {
          const option = document.createElement("option");
          option.value = sub;
          option.textContent = sub;
          upjatiSelect.appendChild(option);
        });
      }

    }); 
    
  

  })();

  

function confirmClearAll() {
  //alert(keyId); return false;
  Swal.fire({
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'आप सभी परिचय विवरण मिटाना चाहते हैं! ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'हाँ, इसे साफ़ करें!',
    cancelButtonText: 'रद्द करें',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      // perform delete action
      //Swal.fire('Deleted!', 'Your item has been deleted.', 'success');
      // Redirect to CakePHP delete route (use POST-safe method if needed)
      window.location.href = `/users/clear-parichay-patra/`;
    }
  });
}


function toggleDivIfMarried() {
    //alert('showIfMarried'); //return false;
    const reletion = document.getElementById('fm_reletion_with_family_head'); //alert(reletion.value);
    const select = document.getElementById('fm_marital_status'); //alert(select.value); 
    const ifMarriedDiv = document.getElementById('ifMarried');
    const latePatiPatniDiv = document.getElementById('latePatiPatniDiv');

    if (select.value === 'विवाहित') {
      ifMarriedDiv.style.display = 'block';
      latePatiPatniDiv.style.display = 'none';
    }else if(select.value === 'अन्य(विधवा/विधुर)'){
      latePatiPatniDiv.style.display = 'block';
      ifMarriedDiv.style.display = 'none';
    } else {
      ifMarriedDiv.style.display = 'none';
       latePatiPatniDiv.style.display = 'none';
    }

  
}

function copyMainAddress() {
      const main = document.getElementById('mainAddress').value;
      const presentInput = document.getElementById('fm_present_address');
      const checkbox = document.getElementById('copyAddress');

      if (checkbox.checked) {
        presentInput.value = main;
      } else {
        presentInput.value = '';
      }
}


function formatDateToYMD(dateStr) {
    const parts = dateStr.split(/[-\/]/); // handles both "dd-mm-yyyy" and "dd/mm/yyyy"
    if (parts.length !== 3) return null;

    const [day, month, year] = parts;
    return `${year}-${month.padStart(2, '0')}-${day.padStart(2, '0')}`;
}

function formatDate(dateString) {
  const date = new Date(dateString); // Expects format YYYY-MM-DD
  const options = { day: 'numeric', month: 'long', year: 'numeric' };
  return date.toLocaleDateString('en-GB', options);
}

