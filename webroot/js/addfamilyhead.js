

  flatpickr("#dateofbirth", {
    dateFormat: "d-m-Y", // Example format: 2025-05-20
    maxDate: "today"
  }); 

  flatpickr("#user_dateofbirth", {
    dateFormat: "d-m-Y", // Example format: 2025-05-20
    maxDate: "today"
  });
  
  (() => {
    'use strict';

    const registerform = document.querySelectorAll('#registerform');
    Array.from(registerform).forEach(form => {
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
          const memberInputs = document.querySelectorAll('input[name="members[]"]');
          const count = memberInputs.length;
          if (count === 0) {
            Swal.fire({
              icon: 'error',
              title: 'कोई परिवार सदस्य नहीं जोड़ा गया',
              text: 'कृपया फॉर्म सबमिट करने से पहले कम से कम एक परिवार सदस्य जोड़ें।',
            });
            return; // Stop form submission
          }

          Swal.fire({
            title: 'क्या आप सुनिश्चित हैं?',
            text: 'क्या आप वाकई यह सभी परिचय विवरण सबमिट करना चाहते हैं?',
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

    document.addEventListener('DOMContentLoaded', function () {
      const modalEl = document.getElementById('addFamilyMemberModal');
      if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function () {
          const form = document.getElementById('addfamilyform');
          if (form) {
            //flatpickr("#dateofbirth").clear();
            form.reset();
            form.classList.remove('was-validated'); // Remove previous validation
          }
        });
      }
    });

    const addfamilyform = document.querySelectorAll('#addfamilyform');    

    Array.from(addfamilyform).forEach(form => {      

      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
          form.classList.add('was-validated'); // Add only if invalid
          return;
        } else {
          event.preventDefault(); // Prevent actual form submission
          form.classList.add('was-validated');

          const reletion = document.getElementById('fm_reletion_with_family_head').value.trim(); //alert(reletion); //return false;
          const fullName = document.getElementById('fm_full_name').value.trim();
          const gender = document.getElementById('fm_gender').value.trim();
          const age = document.getElementById('fm_age').value.trim();
          const dateofbirth = document.getElementById('dateofbirth').value.trim();
          const formattedDOB = formatDateToYMD(dateofbirth);
          const blood_group = document.getElementById('fm_blood_group').value.trim();
          const education = document.getElementById('fm_education').value.trim();
          const employment = document.getElementById('fm_employment').value.trim();
          var marital_status = document.getElementById('fm_marital_status').value.trim();
          //const maritalStatuses = <?php //echo json_encode($marital_statuses);?>;
          //var isMarried = maritalStatuses[marital_status];
          var marital_full_name = document.getElementById('fm_marital_full_name').value.trim();
          var marital_gotra = document.getElementById('fm_marital_gotra').value.trim();
          var marital_upjati = document.getElementById('fm_marital_upjati').value.trim();
          var marital_full_address = document.getElementById('fm_marital_full_address').value.trim();
          var marital_city = document.getElementById('fm_marital_city').value.trim();
          var marital_state = document.getElementById('fm_marital_state').value.trim();
          var marital_mobile = document.getElementById('fm_marital_mobile').value.trim();
          var late_husband_wife = document.getElementById('fm_late_husband_wife').value.trim();

          var title1 = marital_titles[reletion]['title_1']; //alert(title1);
          var title2 = marital_titles[reletion]['title_2']; //alert(title2);
          var maritalDetails ='';
          if(marital_status ==='विवाहित'){
            maritalDetails +='<b>'+title1+'- </b>'+marital_full_name+'<br>';
            maritalDetails +='<b>'+title2+'- </b>'+marital_full_address+'<br>';
            maritalDetails +='<b>गोत्र - </b>'+marital_gotra+'<br>';
            maritalDetails +='<b>उपजाती - </b>'+marital_upjati+'<br>';
            maritalDetails +='<b>नगर / शहर - </b>'+marital_city+'<br>';
            maritalDetails +='<b>राज्य- </b>'+marital_state+'<br>';
            maritalDetails +='<b>मोबाईल नंबर- </b>'+marital_mobile+'<br>';
            
          }

          if(marital_status ==='अन्य(विधवा/विधुर)'){
            maritalDetails +='<b>स्वर्गवासी पती/पत्नी का नाम - </b>'+late_husband_wife+'<br>';            
          }

          const present_address = document.getElementById('fm_present_address').value.trim();
          const aboutme = document.getElementById('fm_aboutme').value.trim();
          
          const memberID = Date.now()+Math.floor(Math.random() * 10000); 
          
          const familyMemberTable = document.getElementById('memberTable');
          const memberTableBody = document.getElementById('memberTableBody');
          if (!memberTableBody) {
            console.error('Error: Table body with ID "memberTableBody" not found in the DOM.');
            return;
          }

          const row = document.createElement('tr');
          row.id = `row_${memberID}`; // Set a unique ID
          // <button class="btn btn-xm btn-warning"><i class="bi bi-pencil"></i></button> 
          row.innerHTML = `
            <td><b>${reletion}</b></td>
            <td><b>नाम</b> - ${fullName} <br> 
            ${gender}, <b>आयु</b> - ${age} , <b>रक्त समूह</b> - ${blood_group}  <br>
            <b>जन्म तिथि</b> - ${formatDate(formattedDOB)} <br>
            <b>उच्च शिक्षा</b> - ${education}  <br>
            <b>रोज़गार/व्यवसाय</b> - ${employment} <br>
            <b>वर्तमान पता</b> - ${present_address}  <br>
            <b>व्यक्तित्व के बारे में</b> - ${aboutme}
            </td>
            <td><b>${marital_status}</b></td>
            <td>${maritalDetails}</td>            
            <td>
              <a href="javascript:void(0);" class="btn btn-sm btn-danger" onclick="confirmDeleteMember(${memberID});"><i class="bi bi-trash"></i></a>
            </td>
          `;
          memberTableBody.appendChild(row);            
          
          let familyMembersArray = [];
          const newMember = { reletion_with_family_head: reletion, full_name: fullName, gender: gender, age: age, dob: formattedDOB, blood_group: blood_group, education: education, employment: employment, marital_status: marital_status, marital_full_name: marital_full_name, marital_gotra: marital_gotra, marital_upjati: marital_upjati, marital_full_address: marital_full_address, marital_city: marital_city, marital_state: marital_state, marital_mobile: marital_mobile, late_husband_wife:late_husband_wife, present_address: present_address, aboutme: aboutme};
          // Add to the array
          familyMembersArray.push(newMember);
          const memberIndex = familyMembersArray.length - 1;
          // Append hidden inputs to the main form
          const hiddenContainer = document.getElementById('registerform'); 
          const hiddenInput = document.createElement('input');
          hiddenInput.type = 'hidden';
          hiddenInput.name = 'members[]';
          hiddenInput.id = memberID;          
          hiddenInput.value = JSON.stringify(familyMembersArray);
          hiddenContainer.appendChild(hiddenInput); // or use form.appendChild(...)

          /* Object.entries(newMember).forEach(([key, value]) => {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = `family_members[${memberIndex}][${key}]`;
            hiddenInput.value = value;
            hiddenContainer.appendChild(hiddenInput); // or use form.appendChild(...)
          }); */
          
          
          // Reset form
          form.reset();
          form.classList.remove('was-validated'); // Reset validation state

          const modalEl = document.getElementById('addFamilyMemberModal');

          // Check if modal element is valid
          if (!modalEl) {
            console.error("Modal element with ID 'addFamilyMemberModal' not found.");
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
          const ifMarriedDiv = document.getElementById('ifMarried');
          ifMarriedDiv.style.display = 'none';

          flatpickr("#dateofbirth").clear();
          modal.hide();
          

        }
        form.classList.add('was-validated');
      }, false);
    });


    const subCategories = {
      1: [
        { id: 'apple', name: 'Apple' },
        { id: 'banana', name: 'Banana' },
        { id: 'mango', name: 'Mango' }
      ],
      2: [
        { id: 'carrot', name: 'Carrot' },
        { id: 'spinach', name: 'Spinach' },
        { id: 'potato', name: 'Potato' }
      ]
    };

    //const upjatis = <?php echo json_encode($upjatisHindi);?>;

    document.getElementById('Gotra').addEventListener('change', function () {
      const gotraId = this.value;
      const upjatiSelect = document.getElementById('upjati');

      // Clear existing options
      upjatiSelect.innerHTML = '<option value=""> -- उपजाती चुनें* -- </option>';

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

    document.getElementById('fm_marital_gotra').addEventListener('change', function () {
      const fm_marital_gotra_ID = this.value;
      const fm_marital_upjati_Select = document.getElementById('fm_marital_upjati');

      // Clear existing options
      fm_marital_upjati_Select.innerHTML = '<option value=""> -- उपजाती चुनें* -- </option>';

      // Populate new options
      if (upjatis[fm_marital_gotra_ID]) {
        Object.keys(upjatis[fm_marital_gotra_ID]).forEach(sub => {
          const option = document.createElement("option");
          option.value = sub;
          option.textContent = sub;
          fm_marital_upjati_Select.appendChild(option);
        });
      }

    }); 

    //const marital_titles = <?php echo json_encode($marital_titles);?>;

    document.getElementById('fm_reletion_with_family_head').addEventListener('change', function () {
      //alert('onChange fm_reletion_with_family_head');
      const relation_ID = this.value;
      const fm_marital_full_name = document.getElementById('fm_marital_full_name');
      const fm_marital_full_address = document.getElementById('fm_marital_full_address'); 
      //const relationName = document.getElementById('relationName'); 
      var title1 = marital_titles[relation_ID]['title_1']; //alert(title1);
      var title2 = marital_titles[relation_ID]['title_2']; //alert(title2);
      fm_marital_full_name.placeholder = title1;
      fm_marital_full_address.placeholder = title2;
      //relationName.innerHTML = relation_ID;
      
      const marital_status = document.getElementById('fm_marital_status');
      if (relation_ID === 'पिता') {
        marital_status.disabled = true;   // Disable dependent select
        marital_status.value = "";        // Optional: reset value        
      }
      else if (relation_ID === 'पत्नी') {
        marital_status.disabled = false;   // Disable dependent select
        marital_status.value = "विवाहित";        // Optional: reset value        
      }else{
        marital_status.disabled = false;  // Enable dependent select
      }
      toggleDivIfMarried();
      

    });


  })();

  
function confirmDeleteMember(memberID) {
  //alert(memberID); return false;
  Swal.fire({
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'क्या आप इस परिवार सदस्य को हटाना चाहते हैं? ',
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

