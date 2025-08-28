function editLesson(id, index) {

    let lessonDiv = document.getElementById('lesson_' + id);
    lessonDiv.style.display = 'none';

    let lesname = lessonDiv.querySelector('span:nth-child(1)').innerText.split(' ')[1];
    let cost = lessonDiv.querySelector('span:nth-child(2)').innerText.split(' ')[3];
    let lescount = lessonDiv.querySelector('span:nth-child(3)').innerText.split(' ')[2];

    let name = "sub_" + index

    let editForm = document.createElement('form');
    editForm.method = 'POST';
    editForm.action = '';
    editForm.innerHTML = `
        <input type="hidden" name="lesson_id" value="${id}">
        <label for="lesname">Դասը ՝</label>
        <input type="text" name="lesname" value="${lesname}">
        <label for="cost">1 Դասի արժեքը ՝</label>
        <input type="text" name="cost" value="${cost}">
        <label for="lescount">Դասերի քանակը ՝</label>
        <input type="text" name="lescount" value="${lescount}">
        <button style="margin-left:1%;padding: 3px 5px;border-radius: 2%;background-color: #2020ff;" type="submit" name="${name}">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z"/>
            </svg>
        </button>
    `;

    lessonDiv.parentNode.insertBefore(editForm, lessonDiv);
}




let amount = 0;

function check(id) {
    let lessonDiv = document.getElementById('lesson_' + id);
    let cost = parseFloat(lessonDiv.querySelector('span:nth-child(2)').innerText.split(' ')[3]);
    let lescount = parseFloat(lessonDiv.querySelector('span:nth-child(3)').innerText.split(' ')[2]);
    let sum = cost * lescount;

    let checkbox = document.getElementById('checkbox_' + id);
    let form = document.querySelector('form[action="./payment.php"]');
    let total = document.getElementById('total');
    let final = document.getElementById('final_amount')
    let discount_percentage = parseFloat(document.getElementById('discount_percentage').innerText);

    if (checkbox.checked) {
        let checked = document.createElement('input');
        checked.type = 'hidden';
        checked.value = sum;
        checked.name = 'sum_' + id;
        form.appendChild(checked);

        amount += sum;
    } else {
        let existingInput = form.querySelector('input[name="sum_' + id + '"]');
        if (existingInput) {
            amount -= parseFloat(existingInput.value);
            existingInput.remove();
        }
    }

    total.innerText = Math.round(amount);

    let finalAmount = amount;
    if (finalAmount > 200000) {
        finalAmount -= (discount_percentage * finalAmount) / 100;
    }

    final.innerText = Math.round(finalAmount)


}


let visibleUser = false

function addUser() {
    let newUser = document.getElementById('newUser')

    if (!visibleUser) {
        newUser.style.display = 'block'
        
    } else {
        newUser.style.display = 'none'
    }
    
    visibleUser = !visibleUser
}
