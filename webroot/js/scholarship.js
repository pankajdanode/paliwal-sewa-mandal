

  flatpickr("#dateofbirth", {
    dateFormat: "d-m-Y", // Example format: 2025-05-20
    maxDate: "today"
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

    // add educational details form START
    document.addEventListener('DOMContentLoaded', function () {
      const modalEl = document.getElementById('addEducationalDetailsModal');
      if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function () {
          const form = document.getElementById('addeducationaldetailsform');
          if (form) {
            //flatpickr("#dateofbirth").clear();
            form.reset();
            form.classList.remove('was-validated'); // Remove previous validation
          }
        });
      }
    });

    const addeducationaldetailsform = document.querySelectorAll('#addeducationaldetailsform');    

    Array.from(addeducationaldetailsform).forEach(form => {      

      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
          form.classList.add('was-validated'); // Add only if invalid
          return;
        } else {
          event.preventDefault(); // Prevent actual form submission
          form.classList.add('was-validated');

          const educationLevel = document.getElementById('ed_education_level').value.trim(); 
          //alert(reletion); //return false;          
          const courseName = document.getElementById('ed_course_name').value.trim();
          const studyMode = document.getElementById('ed_study_mode').value.trim();
          const pasingYear = document.getElementById('ed_pasing_year').value.trim();
          const semester = document.getElementById('ed_semester').value.trim();

          const marksPercentage = document.getElementById('ed_marks_percentage').value.trim();
          const boardUniversityName = document.getElementById('ed_board_university_name').value.trim();
          const schoolCollegeName = document.getElementById('ed_school_college_name').value.trim();
          const schoolCollegeAddress = document.getElementById('ed_school_college_address').value.trim();
          //const formattedDOB = formatDateToYMD(dateofbirth);

          const edID = Date.now()+Math.floor(Math.random() * 10000); 
          const educationalDetailsTableBody = document.getElementById('EducationalDetailsTableBody');
          if (!educationalDetailsTableBody) {
            console.error('Error: Table body with ID "educationalDetailsTableBody" not found in the DOM.');
            return;
          }

          const row = document.createElement('tr');
          row.id = `row_${edID}`; // Set a unique ID
          // <button class="btn btn-xm btn-warning"><i class="bi bi-pencil"></i></button> 
          row.innerHTML = `
            <td>${educationLevel}</td>
            <td>${courseName}</td>
            <td>${studyMode}</td>
            <td>${pasingYear}</td>
            <td>${semester}</td>
            <td>${marksPercentage}%</td>
            <td>${boardUniversityName}</td>
            <td>${schoolCollegeName}</td> 
            <td>${schoolCollegeAddress}</td>           
            <td>
              <a href="javascript:void(0);" class="btn btn-sm btn-danger" onclick="confirmDeleteEd(${edID});"><i class="bi bi-trash"></i></a>
            </td>
          `;
          educationalDetailsTableBody.appendChild(row);            
          
          let edArray = [];
          const newEds = { education_level: educationLevel, course_name: courseName, study_mode: studyMode, pasing_year: pasingYear, semester: semester, marks_percentage: marksPercentage, board_university_name: boardUniversityName, school_college_name: schoolCollegeName, school_college_address: schoolCollegeAddress};
          // Add to the array
          edArray.push(newEds);
          const memberIndex = edArray.length - 1;
          // Append hidden inputs to the main form
          const hiddenContainer = document.getElementById('scholarshipform'); 
          const hiddenInput = document.createElement('input');
          hiddenInput.type = 'hidden';
          hiddenInput.name = 'eds[]';
          hiddenInput.id = edID;          
          hiddenInput.value = JSON.stringify(edArray);
          hiddenContainer.appendChild(hiddenInput); // or use form.appendChild(...)
          
          
          // Reset form
          form.reset();
          form.classList.remove('was-validated'); // Reset validation state

          const modalEl = document.getElementById('addEducationalDetailsModal');

          // Check if modal element is valid
          if (!modalEl) {
            console.error("Modal element with ID 'addEducationalDetailsModal' not found.");
            return;
          }

          // Get or create the modal instance
          let modal = bootstrap.Modal.getInstance(modalEl);
          if (!modal) {
            modal = new bootstrap.Modal(modalEl, {
              backdrop: 'static',
              keyboard: false
            });
          }
          // Hide the modal
          
          modal.hide();
          

        }
        form.classList.add('was-validated');
      }, false);
    });

    // add educational details form END

    // add recommended by form START
    document.addEventListener('DOMContentLoaded', function () {
      const modalEl = document.getElementById('addRecommendedByModal');
      if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function () {
          const form = document.getElementById('addrecommendedform');
          if (form) {
            //flatpickr("#dateofbirth").clear();
            form.reset();
            form.classList.remove('was-validated'); // Remove previous validation
          }
        });
      }
    });

    const addrecommendedform = document.querySelectorAll('#addrecommendedform');    

    Array.from(addrecommendedform).forEach(form => {      

      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
          form.classList.add('was-validated'); // Add only if invalid
          return;
        } else {
          event.preventDefault(); // Prevent actual form submission
          form.classList.add('was-validated');

          const name = document.getElementById('rb_name').value.trim(); //alert(name); //return false;          
          const mobileNumber = document.getElementById('rd_mobile_number').value.trim();
          const email = document.getElementById('rb_email').value.trim();
          const address = document.getElementById('rb_address').value.trim();
          //const formattedDOB = formatDateToYMD(dateofbirth);

          const rbID = Date.now()+Math.floor(Math.random() * 10000); 
          const recommendedByTableBody = document.getElementById('RecommendedByTableBody');
          if (!recommendedByTableBody) {
            console.error('Error: Table body with ID "educationalDetailsTableBody" not found in the DOM.');
            return;
          }

          const row = document.createElement('tr');
          row.id = `row_${rbID}`; // Set a unique ID
          // <button class="btn btn-xm btn-warning"><i class="bi bi-pencil"></i></button> 
          row.innerHTML = `
            <td>${name}</td>
            <td>${mobileNumber}</td>
            <td>${email}</td>
            <td>${address}</td>         
            <td>
              <a href="javascript:void(0);" class="btn btn-sm btn-danger" onclick="confirmDeleteRb(${rbID});"><i class="bi bi-trash"></i></a>
            </td>
          `;
          recommendedByTableBody.appendChild(row);            
          
          let rbArray = [];
          const newRbs = { name: name, mobile_number: mobileNumber, email: email, address: address};
          // Add to the array
          rbArray.push(newRbs);
          const memberIndex = rbArray.length - 1;
          // Append hidden inputs to the main form
          const hiddenContainer = document.getElementById('scholarshipform'); 
          const hiddenInput = document.createElement('input');
          hiddenInput.type = 'hidden';
          hiddenInput.name = 'rbs[]';
          hiddenInput.id = rbID;          
          hiddenInput.value = JSON.stringify(rbArray);
          hiddenContainer.appendChild(hiddenInput); // or use form.appendChild(...)
          
          
          // Reset form
          form.reset();
          form.classList.remove('was-validated'); // Reset validation state

          const modalEl = document.getElementById('addRecommendedByModal');

          // Check if modal element is valid
          if (!modalEl) {
            console.error("Modal element with ID 'addRecommendedByModal' not found.");
            return;
          }

          // Get or create the modal instance
          let modal = bootstrap.Modal.getInstance(modalEl);
          if (!modal) {
            modal = new bootstrap.Modal(modalEl, {
              backdrop: 'static',
              keyboard: false
            });
          }
          // Hide the modal
          
          modal.hide();
          

        }
        form.classList.add('was-validated');
      }, false);
    });

    // add recommended by form END

    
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

    
    
    

    



    let storedFiles = [];
    const fileInput = document.getElementById('files');
    const preview = document.getElementById('preview');

    const MAX_SIZE = 300 * 1024; // 100 KB

    fileInput.addEventListener('change', function () {

      let newFiles = Array.from(this.files);

      

    // ===== FILE SIZE VALIDATION START =====
    const invalidFiles = newFiles.filter(function(file) {
        return file.size > MAX_SIZE;
    });

    if (invalidFiles.length > 0) {

        /* let names = invalidFiles.map(function(f) {
            return f.name;
        }).join("\n");
        alert("These files exceed 300 KB limit:\n" + names); */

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


        

        this.value = "";                 // clear input
        fileInput.classList.add('is-invalid');
        return;                          // STOP further execution
    }

    fileInput.classList.remove('is-invalid');
    // ===== FILE SIZE VALIDATION END =====

        storedFiles = [...storedFiles, ...Array.from(this.files)];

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


function confirmDeleteEd(memberID) {
  //alert(memberID); return false;
  Swal.fire({
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'क्या आप इस शैक्षणिक विवरण को हटाना चाहते हैं? ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'हाँ, हटाएं!',
    cancelButtonText: 'रद्द करें',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      const row = document.getElementById(`row_${memberID}`);
      if (row) {
          row.remove();
      }
      // Remove hidden input
      const hiddenInput = document.getElementById(`${memberID}`);
      if (hiddenInput) {
          hiddenInput.remove();
      }      
    }
  });
}

function confirmDeleteRb(memberID) {
  //alert(memberID); return false;
  Swal.fire({
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'क्या आप इस सिफारिशकर्ता को हटाना चाहते हैं? ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'हाँ, हटाएं!',
    cancelButtonText: 'रद्द करें',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      const row = document.getElementById(`row_${memberID}`);
      if (row) {
          row.remove();
      }
      // Remove hidden input
      const hiddenInput = document.getElementById(`${memberID}`);
      if (hiddenInput) {
          hiddenInput.remove();
      }
      // perform delete action
      //Swal.fire('Deleted!', 'Your item has been deleted.', 'success');
      // Redirect to CakePHP delete route (use POST-safe method if needed)
      //window.location.href = `/users/clear-parichay-patra/`;
    }
  });
}

function deleteScholarship(scholarshipID) {
  alert(scholarshipID);return false;
  Swal.fire({
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'क्या आप इस स्कॉलरशिप आवेदन को हटाना चाहते हैं? ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'हाँ, हटाएं!',
    cancelButtonText: 'रद्द करें',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      // perform delete action Redirect to CakePHP delete route (use POST-safe method if needed)
      window.location.href = '/admin/scholarships/delete/'+scholarshipID;
    }
  });
}

function deleteScholarshipPermanant(scholarshipID) {
  alert(scholarshipID); return false;
  Swal.fire({
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'क्या आप इस स्कॉलरशिप आवेदन को हमेशा के लिये हटाना चाहते हैं? ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'हाँ, हटाएं!',
    cancelButtonText: 'रद्द करें',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      // perform delete action Redirect to CakePHP delete route (use POST-safe method if needed)
      window.location.href = '/admin/scholarships/deletepermanant/'+scholarshipID;
    }
  });
}

function confirmDeleteDocument(scholarshipID, docID) {
  //alert(scholarshipID); alert(docID);  return false;
  Swal.fire({
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'क्या आप इस दस्तावेज़ों को हटाना चाहते हैं? ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'हाँ, हटाएं!',
    cancelButtonText: 'रद्द करें',
    customClass: {
      confirmButton: 'btn btn-danger me-2',
      cancelButton: 'btn btn-secondary'
    },
    buttonsStyling: false
  }).then((result) => {
    if (result.isConfirmed) {
      // perform delete action Redirect to CakePHP delete route (use POST-safe method if needed)
      window.location.href = '/admin/scholarships/deletedocument/'+scholarshipID+'/'+docID;
    }
  });
}