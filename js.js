let tasks = JSON.parse(localStorage.getItem('tasks') || '[]');

function saveAndRender() {
  localStorage.setItem('tasks', JSON.stringify(tasks));
  renderTasks();
}

function createTask() {
  const input = document.getElementById('taskInput');
  const title = input.value.trim();
  if (!title) return;

  tasks.push({ id: Date.now() + Math.random(), title });
  input.value = '';
  saveAndRender();
}

function renderTasks() {
  const list = document.getElementById('taskList');
  list.innerHTML = '';

  tasks.forEach(task => {
    const li = document.createElement('li');

    const span = document.createElement('span');
    span.textContent = task.title;

    const actions = document.createElement('div');
    actions.className = 'actions';

    const editBtn = document.createElement('button');
    editBtn.textContent = 'Edytuj';
    editBtn.onclick = () => updateTask(task.id);

    const deleteBtn = document.createElement('button');
    deleteBtn.textContent = 'Usuń';
    deleteBtn.onclick = () => deleteTask(task.id);

    actions.append(editBtn, deleteBtn);
    li.append(span, actions);
    list.appendChild(li);
  });
}

function updateTask(id) {
  const task = tasks.find(t => t.id === id);
  if (!task) return;

  const newTitle = prompt('Edytuj treść zadania:', task.title);
  if (!newTitle || !newTitle.trim()) return;

  task.title = newTitle.trim();
  saveAndRender();
}

function deleteTask(id) {
  tasks = tasks.filter(t => t.id !== id);
  saveAndRender();
}

renderTasks();
