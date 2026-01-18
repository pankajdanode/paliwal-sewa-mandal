
  

function deleteScholarship(scholarshipID) {
  //alert(scholarshipID);return false;
  Swal.fire({
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'क्या आप इस स्कॉलरशिप आवेदन को आस्थायी तौर पर हटाना चाहते हैं ? ',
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
  //alert(scholarshipID); return false;
  Swal.fire({
    title: 'क्या आप सुनिश्चित हैं?',
    text: 'क्या आप इस स्कॉलरशिप आवेदन को हमेशा के लिये हटाना चाहते हैं ? यह कार्रवाई वापस नहीं की जा सकती क्योंकि सभी विवरण स्थायी रूप से हटा दिए जाएंगे।',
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
