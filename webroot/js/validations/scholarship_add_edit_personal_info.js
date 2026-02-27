window.FormValidators = window.FormValidators || {};

window.FormValidators['scholarship-personal-info'] = function (validator) {

  validator
    .addField('#student_name', [
            { rule: 'required', errorMessage: 'पूरा नाम (Full Name) आवश्यक है' }
        ])
        .addField('#parents_name', [
            { rule: 'required', errorMessage: 'पिता / माता का नाम आवश्यक है' },
            //{ rule: 'email', errorMessage: 'मान्य ई-मेल दर्ज करें' }
        ])     
        .addField('#gender', [
            { rule: 'required', errorMessage: 'आप कौन हैं आवश्यक है' }
        ])
        .addField('#date_of_birth', [
            { rule: 'required', errorMessage: 'जन्म तिथि आवश्यक है' }
        ])
        .addField('#age', [
            { rule: 'required', errorMessage: 'आयु आवश्यक है' }
        ])
        .addField('#blood_group', [
            { rule: 'required', errorMessage: 'समूह आवश्यक है' }
        ])
        .addField('#gotra', [
            { rule: 'required', errorMessage: 'गोत्र आवश्यक है' }
        ])
        .addField('#upjati', [
            { rule: 'required', errorMessage: 'उपजाती आवश्यक है' }
        ])
        .addField('#marwad_gaon', [
            { rule: 'required', errorMessage: 'राजस्थान  का  मूल गाव आवश्यक है' }
        ]);
};
