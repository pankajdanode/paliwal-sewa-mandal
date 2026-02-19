window.ModalBehaviors = {

    /* GENERIC DEPENDENT DROPDOWN (GOTRA → UPJATI) */
    dependentSelect(e, el, root) {
        //alert('In dependentSelect fired'); return false;

        const targetSelector = el.dataset.target;
        const sourceSelector = el.dataset.source;

        if (!targetSelector || !sourceSelector) return;

        const target = root.querySelector(targetSelector);
        const sourceEl = root.querySelector(sourceSelector);

        if (!target || !sourceEl) return;

        let data = {};
        try {
            data = JSON.parse(sourceEl.dataset.source);
        } catch {
            return;
        }

        const value = el.value;

        target.innerHTML = '<option value=""> -- उपजाती चुनें* -- </option>';

        if (!data[value]) return;

        Object.entries(data[value]).forEach(([key, label]) => {
            const opt = document.createElement('option');
            opt.value = key;
            opt.textContent = label;
            target.appendChild(opt);
        });
    },
    
    relationChange(e, el, root) {
        //alert('relationChange fired'); //return false;
        const relation = el.value;
        const status = root.querySelector('#fm_marital_status');
        const name = root.querySelector('#fm_marital_full_name');
        const address = root.querySelector('#fm_marital_full_address');

        if (window.marital_titles?.[relation]) {
            name.placeholder = marital_titles[relation].title_1;
            address.placeholder = marital_titles[relation].title_2;
        }

        if (relation === 'पिता') {
            status.disabled = true;
            status.value = '';
        } else if (relation === 'पत्नी') {
            status.disabled = false;
            status.value = 'विवाहित';
        } else {
            status.disabled = false;
        }

        ModalBehaviors.toggleMarital(e, status, root);
    },

    toggleMarital(e, el, root) {
        //alert('toggleMarital fired'); //return false;
        const ifMarried = root.querySelector('#ifMarried');
        const late = root.querySelector('#latePatiPatniDiv');

        if (el.value === 'विवाहित') {
            ifMarried.style.display = 'block';
            late.style.display = 'none';
        }
        else if (el.value === 'अन्य(विधवा/विधुर)') {
            late.style.display = 'block';
            ifMarried.style.display = 'none';
        }
        else {
            ifMarried.style.display = 'none';
            late.style.display = 'none';
        }
    },

    copyAddress(e, el, root) {
        //alert('copyAddress fired'); //return false;
        const source = document.querySelector(el.dataset.source);
        const target = root.querySelector(el.dataset.target);

        if (!source || !target) return;

        target.value = el.checked ? source.value : '';
    }
};
