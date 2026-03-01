window.FormValidators = window.FormValidators || {};

window.FormValidators['news'] = function (validator) {

  validator
        .addField('#event_date', [
            { rule: 'required', errorMessage: 'Select event date' }
        ])  
        .addField('#title', [
            { rule: 'required', errorMessage: 'Title Required' }
        ])
        .addField('#description', [
            { rule: 'required', errorMessage: 'Description required.' }
        ])
        .addField('#files', [
            { rule: 'required', errorMessage: 'Upload images' }
        ]);
};  
