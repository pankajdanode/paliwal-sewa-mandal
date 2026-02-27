window.FormValidators = window.FormValidators || {};

window.FormValidators['scholarship-other-info'] = function (validator) {

  validator
    .addField('#student_address', [
            { rule: 'required', errorMessage: 'पूरा पता आवश्यक है' }
        ])
        .addField('#email', [
            { rule: 'required', errorMessage: 'ई-मेल आवश्यक है' },
            { rule: 'email', errorMessage: 'मान्य ई-मेल दर्ज करें' }
        ])
        .addField('#mobile', [
            { rule: 'required', errorMessage: 'मोबाईल नंबर आवश्यक है' }
        ])
        .addField('#income_source', [
            { rule: 'required', errorMessage: 'पिता / माता का पेशा आवश्यक है' }
        ])
        .addField('#annual_income', [
            { rule: 'required', errorMessage: 'वार्षिक पारिवारिक आय आवश्यक है' }
        ])
        .addField('#other_family_members_income', [
            { rule: 'required', errorMessage: 'परिवार के अन्य व्यक्तीयो कि आय आवश्यक है' }
        ])
        .addField('#bank_account_name', [
            { rule: 'required', errorMessage: 'खाता धारक का नाम आवश्यक है' }
        ])
        .addField('#bank_name', [
            { rule: 'required', errorMessage: 'बैंक का नाम (Bank Name) आवश्यक है' }
        ])
        .addField('#bank_account_number', [
            { rule: 'required', errorMessage: 'खाता संख्या आवश्यक है' }
        ])
        .addField('#bank_ifsc_code', [
            { rule: 'required', errorMessage: 'IFSC कोड (IFSC Code) आवश्यक है' }
        ])
        .addField('#bank_branch_address', [
            { rule: 'required', errorMessage: 'शाखा का नाम, पता  चुनें' }
        ])
        ;
};
