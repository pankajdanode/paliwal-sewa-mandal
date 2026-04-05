window.FormValidators = window.FormValidators || {};

window.FormValidators['designation-add'] = function (validator) {

    validator
        .addField('#name', [
            { rule: 'required', errorMessage: 'Name Required' }
        ])        
        .addField('#description', [
            { rule: 'required', errorMessage: 'Description required.' }
        ]);
};

window.FormValidators['designation-edit'] = function (validator) {

    validator
        .addField('#name', [
            { rule: 'required', errorMessage: 'Name Required' }
        ])
        .addField('#description', [
            { rule: 'required', errorMessage: 'Description required.' }
        ]);
};
