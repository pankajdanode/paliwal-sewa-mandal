window.FormValidators = window.FormValidators || {};

window.FormValidators['news-images'] = function (validator) {

  validator
        .addField('#files', [
            { rule: 'minFilesCount', value: 1, errorMessage: 'Upload at least one image' }
            //{ rule: 'required', errorMessage: 'Upload images' }
        ]);
};  
