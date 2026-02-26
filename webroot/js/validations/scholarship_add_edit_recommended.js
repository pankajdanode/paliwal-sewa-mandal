window.FormValidators = window.FormValidators || {};

window.FormValidators['scholarship-recommended'] = function (validator) {

  validator
        .addField('#name', [
            { rule: 'required', errorMessage: 'सिफारिशकर्ता का नाम आवश्यक है' }
        ])
        .addField('#email', [
            { rule: 'required', errorMessage: 'ई-मेल आवश्यक है' },
            { rule: 'email', errorMessage: 'मान्य ई-मेल दर्ज करें' }
        ])
        .addField('#mobile_number', [
            { rule: 'required', errorMessage: 'सिफारिशकर्ता का मोबाईल नंबर आवश्यक है' }
        ])
        .addField('#address', [
            { rule: 'required', errorMessage: 'सिफारिशकर्ता का पता आवश्यक है' }
        ]);
};
