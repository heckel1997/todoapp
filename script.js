const input = document.getElementById('input');
const button = document.getElementById('button');
const list = document.getElementById('task-list');

button.addEventListener("click", function() {
    const taskText = input.value.trim();

    if (taskText === "") return;

    const li = document.createElement("li");
    const span = document.createElement("span");
    span.textContent = taskText;

    const deleteButton = document.createElement("button");
    deleteButton.textContent ="Löschen";
    deleteButton.addEventListener("click", function() {
        li.remove();
    });

    li.appendChild(span);   
    li.appendChild(deleteButton);
    list.appendChild(li);
    
    
    input.value = "";

});