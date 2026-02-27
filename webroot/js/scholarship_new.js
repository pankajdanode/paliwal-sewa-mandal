(() => {
    'use strict';

    const scholarshipform = document.querySelectorAll('#scholarshipform');
    Array.from(scholarshipform).forEach(form => {
      form.addEventListener('submit', event => {
        event.preventDefault();
        
        //const personalInfo = document.getElementById('personalInfoSubmitted').value.trim(); 
        //alert(personalInfo); return false;
        const personalInfo = document.getElementById('personalInfoSubmitted');
        const educations = document.getElementById('educationsSubmitted');
        const recommended = document.getElementById('recommendedSubmitted');
        const other = document.getElementById('otherSubmitted');

        /* if (personalInfo && personalInfo.value === "true") {
            alert("personalInfo Submitted");
        }*/ 
        if (!personalInfo || !educations || !recommended || !other) {
            //alert("personalInfo Not Submitted");
            // Show SweetAlert in Hindi
            Swal.fire({
                icon: 'error',
                title: 'आवश्यक',
                text: 'फ़ॉर्म को सबमिट करने से पहले सभी ज़रूरी जानकारी जैसे कि आवेदक की व्यक्तिगत जानकारी, संपर्क विवरण, आय विवरण, शैक्षणिक जानकारी, सिफारिशकर्ता विवरण और दस्तावेज़ों की सूची भरना आवश्यक है।',
                confirmButtonText: 'ठीक है',
                customClass: {
                confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
            });

            return false;
        }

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
            text: 'फ़ॉर्म को सबमिट करने से पहले सभी ज़रूरी जानकारी जैसे कि आवेदक की व्यक्तिगत जानकारी, संपर्क विवरण, आय विवरण, शैक्षणिक जानकारी, सिफारिशकर्ता विवरण और दस्तावेज़ों की सूची भरना आवश्यक है।',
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

    // Documents and uploads files STARTS 

    let storedFiles = [];
    const fileInput = document.getElementById('files');
    const preview = document.getElementById('preview');

    const MAX_SIZE = 300 * 1024; // 100 KB

    fileInput.addEventListener('change', function () {

    let newFiles = Array.from(this.files);

    const invalidFiles = newFiles.filter(file => file.size > MAX_SIZE);

    if (invalidFiles.length > 0) {

        const names = invalidFiles.map(f => f.name).join("<br>");

        Swal.fire({
            title: 'फ़ाइल साइज अधिक है',
            html: `<strong>ये फ़ाइलें 300 KB से बड़ी हैं:</strong><br>${names}`,
            icon: 'warning',
            confirmButtonText: 'ठीक है',
            customClass: {
                confirmButton: 'btn btn-danger'
            },
            buttonsStyling: false
        });

        fileInput.classList.add('is-invalid');

        // keep only valid files
        newFiles = newFiles.filter(file => file.size <= MAX_SIZE);
    }

    fileInput.classList.remove('is-invalid');

    // Add only valid files
    storedFiles = [...storedFiles, ...newFiles];

    // Remove duplicates
    storedFiles = storedFiles.filter(
        (file, index, self) =>
            index === self.findIndex(f => f.name === file.name && f.size === file.size)
    );

    updateInputFiles();
    renderPreviews();

});

    function updateInputFiles() {
        const dt = new DataTransfer();
        storedFiles.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
    }

    function renderPreviews() {
        preview.innerHTML = '';

        storedFiles.forEach((file, index) => {
            const reader = new FileReader();

            reader.onload = e => {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-3';

                col.innerHTML = `
                    <div class="card shadow-sm">
                        <img src="${e.target.result}" class="card-img-top img-thumbnail"
                            style="height:150px; object-fit:cover;">
                        <div class="card-body p-2 text-center">
                            <a href="javascript:void(0);" class="btn btn-sm btn-danger remove-btn"
                                    data-index="${index}">
                                Remove
                            </a> 
                            
                        </div>
                    </div>
                `;

                preview.appendChild(col);

                col.querySelector('.remove-btn').addEventListener('click', () => {
                    removeFile(index);
                });
            };

            reader.readAsDataURL(file);
        });
    }

    function removeFile(index) {
        storedFiles.splice(index, 1);
        updateInputFiles();
        renderPreviews();
    }

    // Documents and uploads files END

})();

function confirmClearAll() {
    //alert(keyId); return false;
    Swal.fire({
        title: 'क्या आप सुनिश्चित हैं?',
        text: 'क्या आप यह पूरा स्कॉलरशिप आवेदन फॉर्म साफ़ करना चाहते हैं? ',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'हाँ, साफ़ करें',
        cancelButtonText: 'रद्द करें',
        customClass: {
        confirmButton: 'btn btn-danger me-2',
        cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {      
            window.location.href = `/scholarships/clear/`;
        }
    });
}
  