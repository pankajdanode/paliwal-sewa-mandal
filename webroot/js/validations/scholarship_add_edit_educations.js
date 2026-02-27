window.FormValidators = window.FormValidators || {};

window.FormValidators['scholarship-educations'] = function (validator) {

  validator
        .addField('#education_level', [
            { rule: 'required', errorMessage: 'शिक्षा स्तर (Class / Course) आवश्यक है' }
        ])
        .addField('#course_name', [
            { rule: 'required', errorMessage: 'परीक्षा का नाम(Course Name) आवश्यक है' },
            //{ rule: 'email', errorMessage: 'मान्य ई-मेल दर्ज करें' }
        ])
        .addField('#study_mode', [
            { rule: 'required', errorMessage: 'अध्ययन पद्धति(Study Mode) चुने' }
        ])
        .addField('#pasing_year', [
            { rule: 'required', errorMessage: 'उत्तीर्ण वर्ष (Pasing Year) आवश्यक है' }
        ])
        /*.addField('#semester', [
            { rule: 'required', errorMessage: 'सेमेस्टर (Semester) चुने' }
        ])*/
        .addField('#marks_percentage', [
            { rule: 'required', errorMessage: 'परीक्षा में प्राप्त अंक (% / CGPA) आवश्यक है' }
        ])
        .addField('#board_university_name', [
            { rule: 'required', errorMessage: 'बोर्ड / विश्वविद्यालय का नाम आवश्यक है' }
        ])
        .addField('#school_college_name', [
            { rule: 'required', errorMessage: 'स्कूल/कॉलेज का नाम (School/College Name) आवश्यक है' }
        ])
        .addField('#school_college_address', [
            { rule: 'required', errorMessage: 'स्कूल/कॉलेज का पता (Institution Address) आवश्यक है' }
        ]);
};
