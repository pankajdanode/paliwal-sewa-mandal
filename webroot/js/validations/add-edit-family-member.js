window.FormValidators = window.FormValidators || {};

window.FormValidators['family-member'] = function (validator) {

  validator
        .addField('#full_name', [
            { rule: 'required', errorMessage: 'पूरा नाम आवश्यक है' }
        ])  
        .addField('#gender', [
            { rule: 'required', errorMessage: 'आप कौन हैं आवश्यक है' }
        ])
        .addField('#age', [
            { rule: 'required', errorMessage: 'आयु आवश्यक है' }
        ])
        .addField('#dateofbirth', [
            { rule: 'required', errorMessage: 'जन्म तिथि आवश्यक है' }
        ])        
        .addField('#blood_group', [
            { rule: 'required', errorMessage: 'समूह आवश्यक है' }
        ])
        .addField('#education', [
            { rule: 'required', errorMessage: 'उच्च शिक्षा आवश्यक है' }
        ])
        /*.addField('#Gotra', [
            { rule: 'required', errorMessage: 'गोत्र आवश्यक है' }
        ])
        .addField('#upjati', [
            { rule: 'required', errorMessage: 'उपजाती आवश्यक है' }
        ])*/
        .addField('#employment', [
            { rule: 'required', errorMessage: 'रोज़गार / व्यवसाय विवरण' }
        ])
        .addField('#present_address', [
            { rule: 'required', errorMessage: 'वर्तमान पता' }
        ])
        .addField('#aboutme', [
            { rule: 'required', errorMessage: 'व्यक्तित्व के बारे में आवश्यक है' }
        ])
        .addField('#reletion_with_family_head', [
            { rule: 'required', errorMessage: 'परिवार मुखिया से संबंध आवश्यक है' }
        ])
        .addField('#marital_status', [
            { rule: 'required', errorMessage: 'वैवाहिक स्थिति आवश्यक है' }
        ]);
};
