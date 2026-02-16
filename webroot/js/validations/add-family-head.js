window.FormValidators = window.FormValidators || {};

window.FormValidators['family-head'] = function (validator) {

  validator
    .addField('#full_name', [
            { rule: 'required', errorMessage: 'परिवार प्रमुख का नाम आवश्यक है' }
        ])
        .addField('#email', [
            { rule: 'required', errorMessage: 'ई-मेल आवश्यक है' },
            { rule: 'email', errorMessage: 'मान्य ई-मेल दर्ज करें' }
        ])
        .addField('#mobile', [
            { rule: 'required', errorMessage: 'मोबाईल नंबर आवश्यक है' }
        ])
        .addField('#Gender', [
            { rule: 'required', errorMessage: 'आप कौन हैं आवश्यक है' }
        ])
        .addField('#dateofbirth', [
            { rule: 'required', errorMessage: 'जन्म तिथि आवश्यक है' }
        ])
        .addField('#age', [
            { rule: 'required', errorMessage: 'आयु आवश्यक है' }
        ])
        .addField('#blood_group', [
            { rule: 'required', errorMessage: 'समूह आवश्यक है' }
        ])
        .addField('#Gotra', [
            { rule: 'required', errorMessage: 'गोत्र आवश्यक है' }
        ])
        /*.addField('#upjati', [
            { rule: 'required', errorMessage: 'उपजाती आवश्यक है' }
        ])*/
        .addField('#State', [
            { rule: 'required', errorMessage: 'राज्य चुनें' }
        ])
        .addField('#district', [
            { rule: 'required', errorMessage: 'जिला आवश्यक है' }
        ])
        .addField('#sub_district', [
            { rule: 'required', errorMessage: 'तहसील / तालुका / प्रखंड आवश्यक है' }
        ])
        .addField('#pincode', [
            { rule: 'required', errorMessage: 'पिन कोड (डाक-कोड) आवश्यक है' }
        ])
        .addField('#address', [
            { rule: 'required', errorMessage: 'पूर्ण डाक पता आवश्यक है' }
        ])
        .addField('#education', [
            { rule: 'required', errorMessage: 'शिक्षा आवश्यक है' }
        ])
        .addField('#employment', [
            { rule: 'required', errorMessage: 'रोज़गार / व्यवसाय विवरण आवश्यक है' }
        ])
        .addField('#aboutme', [
            { rule: 'required', errorMessage: 'व्यक्तित्व के बारे में आवश्यक है' }
        ]);
};
