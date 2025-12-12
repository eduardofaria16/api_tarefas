<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'


const tasks = ref([])
const newForm = ref({ // Formulário para criar NOVAS tarefas
  titulo: '',
  descricao: '',
  status: 0
})
const editingTask = ref(null)

async function loadTasks() {
  try {
    const { data } = await axios.get('/tasks')
    tasks.value =  data.tasks.data
  } catch (error) {
    console.error('Erro ao carregar tarefas:', error)
  }
}

async function createTask() {
  try {

    await axios.post('/tasks', newForm.value)

    newForm.value = { titulo: '', descricao: '', status: false }
    await loadTasks()
  } catch (error) {
    console.error('Erro ao criar tarefa:', error)
  }
}

async function deleteTask(id) {
  try {

    await axios.delete(`/tasks/${id}`)
    await loadTasks()
  } catch (error) {
    console.error('Erro ao excluir tarefa:', error)
  }
}



function startEdit(task) {

  editingTask.value = { ...task }
}


function cancelEdit() {
  editingTask.value = null
}


async function updateTask() {
  if (!editingTask.value) return

  try {
    const id = editingTask.value.id

    // Se o status não for 1, força como 0
    const payload = {
      ...editingTask.value,
      status: editingTask.value.status ? 1 : 0
    }

    await axios.put(`/tasks/${id}`, payload)

    cancelEdit()
    await loadTasks()
  } catch (error) {
    console.error('Erro ao atualizar tarefa:', error)
  }
}

onMounted(() => loadTasks())
</script>

<template>
  <div class="p-6 max-w-2xl mx-auto">
    <h1 class="text-3xl font-extrabold mb-6 text-gray-800">🛠️ Gerenciamento de Tarefas</h1>

    <div class="bg-white p-5 rounded-lg shadow-md mb-8">
      <h2 class="text-xl font-semibold mb-3 text-blue-600">➕ Criar Nova Tarefa</h2>
      <div class="space-y-3">
        <input
          v-model="newForm.titulo"
          class="border p-3 w-full rounded focus:ring-blue-500 focus:border-blue-500"
          placeholder="Título da Tarefa"
        />
        <textarea
          v-model="newForm.descricao"
          class="border p-3 w-full rounded focus:ring-blue-500 focus:border-blue-500 h-24"
          placeholder="Descrição detalhada"
        ></textarea>

        <button
          class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2 rounded-lg transition duration-150"
          @click="createTask"
          :disabled="!newForm.titulo"
        >
          Salvar Tarefa
        </button>
      </div>
    </div>

    <hr class="my-8" />

    <h2 class="text-2xl font-semibold mb-4 text-gray-700">📋 Minhas Tarefas ({{ tasks.length }})</h2>

    <ul class="space-y-4">
      <li
        v-for="task in tasks"
        :key="task.id"
        class="p-4 rounded-lg shadow-sm border flex flex-col sm:flex-row justify-between items-start sm:items-center transition duration-150"
        :class="{
            'bg-green-50 border-green-300': task.status,
            'bg-white border-gray-200': !task.status
        }"
      >
        <div class="flex-1 min-w-0 mb-2 sm:mb-0">
          <h2
            class="font-bold text-lg"
            :class="{ 'line-through text-gray-500': task.status }"
          >
            {{ task.titulo }}
          </h2>
          <p class="text-gray-600 text-sm truncate">{{ task.descricao }}</p>
        </div>

        <div class="flex space-x-3 items-center">

          <button
            @click="toggleStatus(task)"
            class="px-3 py-1 text-xs font-semibold rounded-full transition duration-150"
            :class="{
                'bg-green-500 hover:bg-green-600 text-white': !task.status,
                'bg-yellow-500 hover:bg-yellow-600 text-white': task.status
            }"
            :title="task.status ? 'Marcar como Pendente' : 'Marcar como Concluída'"
          >
            {{ task.status ? '✅ Concluída' : '⏳ Pendente' }}
          </button>

          <button
            class="text-blue-600 hover:text-blue-800 font-medium text-sm"
            @click="startEdit(task)"
          >
            ✏️ Editar
          </button>

          <button
            class="text-red-600 hover:text-red-800 font-medium text-sm"
            @click="deleteTask(task.id)"
          >
            🗑️ Excluir
          </button>
        </div>
      </li>
    </ul>

    <div v-if="editingTask" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
      <div class="bg-white p-6 rounded-lg shadow-2xl max-w-md w-full">
        <h2 class="text-2xl font-bold mb-4 text-blue-600">Editar Tarefa: {{ editingTask.titulo }}</h2>

        <div class="space-y-4">
            <input
              v-model="editingTask.titulo"
              class="border p-3 w-full rounded"
              placeholder="Título"
            />
            <textarea
              v-model="editingTask.descricao"
              class="border p-3 w-full rounded h-24"
              placeholder="Descrição"
            ></textarea>
            <label class="flex items-center space-x-2">
              <input type="checkbox" v-model="editingTask.status" class="w-4 h-4 text-blue-600 rounded" />
              <span class="text-gray-700">Concluída</span>
            </label>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
          <button
            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold px-4 py-2 rounded"
            @click="cancelEdit"
          >
            Cancelar
          </button>
          <button
            class="bg-green-600 hover:bg-green-700 text-white font-bold px-4 py-2 rounded"
            @click="updateTask"
          >
            Salvar Alterações
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
