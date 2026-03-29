window.FormValidators = window.FormValidators || {};

window.FormValidators['news'] = function (validator) {

  validator
        /*.addField('#event_date', [
            { rule: 'required', errorMessage: 'Select event date' }
        ])*/  
        .addField('#title', [
            { rule: 'required', errorMessage: 'Title Required' }
        ])
        .addField('#fin_year', [
            { rule: 'required', errorMessage: 'Financial Year Required' }
        ])
        .addField('#description', [
            { rule: 'required', errorMessage: 'Description required.' }
        ])
        /*.addField('#files', [
            { rule: 'minFilesCount', value: 1, errorMessage: 'Upload at least one image' }
            
        ])*/;
};  
