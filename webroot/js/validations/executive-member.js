window.FormValidators = window.FormValidators || {};

window.FormValidators['executive-member-add'] = function (validator) {

    validator
        .addField('#type', [
            { rule: 'required', errorMessage: 'Select Member Type.' }
        ])
        .addField('#designation_id', [
            { rule: 'required', errorMessage: 'Select Designation.' }
        ])
        .addField('#full_name', [
            { rule: 'required', errorMessage: 'Full Name Required' }
        ])
        .addField('#state', [
            { rule: 'required', errorMessage: 'Select State.' }
        ])
        .addField('#city', [
            { rule: 'required', errorMessage: 'City Required' }
        ])        
        .addField('#file', [
            /*{
                rule: 'required',
                errorMessage: 'Please upload a PDF file'
            },*/
            {
                validator: () => {
                    const input = document.querySelector('#file');
                    return input.files.length > 0;
                },
                errorMessage: 'Please upload a file'
            },
            {
                validator: (value, fields) => {
                    const input = document.querySelector('#file');
                    if (!input.files.length) return false;

                    const file = input.files[0];

                    // Type check
                    if (file.type !== 'application/pdf') {
                        return false;
                    }

                    // Size check (500KB)
                    const maxSize = 0.5 * 1024 * 1024;
                    if (file.size > maxSize) {
                        return false;
                    }

                    return true;
                },
                errorMessage: 'Only PDF allowed & size must be less than 500 KB'
            }
        ]);
};

window.FormValidators['executive-member-edit'] = function (validator) {

    validator
        .addField('#full_name', [
            { rule: 'required', errorMessage: 'Full Name Required' }
        ])
        /*.addField('#fin_year', [
            { rule: 'required', errorMessage: 'Financial Year Required' }
        ])*/
        .addField('#description', [
            { rule: 'required', errorMessage: 'Description required.' }
        ])
        .addField('#file', [
            {
                validator: (value, fields) => {
                    const input = document.querySelector('#file');

                    // If no file selected → allow (edit case)
                    if (!input.files.length) return true;

                    const file = input.files[0];

                    if (file.type !== 'application/pdf') return false;

                    const maxSize = 1 * 1024 * 1024;
                    if (file.size > maxSize) return false;

                    return true;
                },
                errorMessage: 'Only PDF allowed & size must be less than 1 MB'
            }
        ]);
};
