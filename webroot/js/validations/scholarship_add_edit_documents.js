window.FormValidators = window.FormValidators || {};

window.FormValidators['scholarship-documents'] = function (validator) {

  validator
        .addField('#files', [
            { rule: 'required', errorMessage: 'फ़ाइलें / दस्तावेज़ अपलोड करें। प्रत्येक फ़ाइल का आकार <b>300 KB</b> से अधिक नहीं होना चाहिए । ' }
        ]);
};
