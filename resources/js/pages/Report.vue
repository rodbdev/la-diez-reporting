<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <!-- Critical Stock Alert Modal -->
    <div v-if="showCriticalAlert" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4 p-6">
        <div class="flex items-center gap-3 mb-4">
          <AlertTriangle class="h-6 w-6 text-red-600" />
          <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">¡Stock Crítico Detectado!</h3>
        </div>
        <div class="space-y-3 mb-6">
          <div v-for="item in criticalItems" :key="item.id" class="flex justify-between items-center p-3 bg-red-50 dark:bg-red-950/50 rounded-lg">
            <div>
              <p class="font-medium text-red-900 dark:text-red-100">{{ item.name }}</p>
              <p class="text-sm text-red-700 dark:text-red-300">{{ item.location }} - Stock: {{ item.current }}{{ item.unit }}</p>
            </div>
            <span class="text-xs bg-red-200 dark:bg-red-800 text-red-800 dark:text-red-200 px-2 py-1 rounded">CRÍTICO</span>
          </div>
        </div>
        <div class="flex gap-2">
          <button @click="createUrgentOrder" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            Crear Pedido Urgente
          </button>
          <button @click="showCriticalAlert = false" class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg text-sm">
            Cerrar
          </button>
        </div>
      </div>
    </div>

    <div class="p-6">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2">Dashboard de Reportes</h1>
        <p class="text-gray-600 dark:text-gray-400">Gestión de inventario y consumo para restaurantes</p>
      </div>

      <!-- KPI Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 border border-gray-200 dark:border-gray-700">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Ingredientes Críticos</p>
              <p class="text-2xl font-bold text-red-600">{{ criticalCount }}</p>
            </div>
            <div class="h-12 w-12 bg-red-100 dark:bg-red-900/50 rounded-lg flex items-center justify-center">
              <AlertTriangle class="h-6 w-6 text-red-600" />
            </div>
          </div>
          <button 
            v-if="criticalCount > 0" 
            @click="showCriticalAlert = true"
            class="mt-3 text-sm text-red-600 hover:text-red-700 font-medium"
          >
            Ver alertas críticas →
          </button>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 border border-gray-200 dark:border-gray-700">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Stock Bajo</p>
              <p class="text-2xl font-bold text-amber-600">{{ lowStockCount }}</p>
            </div>
            <div class="h-12 w-12 bg-amber-100 dark:bg-amber-900/50 rounded-lg flex items-center justify-center">
              <AlertCircle class="h-6 w-6 text-amber-600" />
            </div>
          </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 border border-gray-200 dark:border-gray-700">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Ubicaciones</p>
              <p class="text-2xl font-bold text-blue-600">4</p>
            </div>
            <div class="h-12 w-12 bg-blue-100 dark:bg-blue-900/50 rounded-lg flex items-center justify-center">
              <MapPin class="h-6 w-6 text-blue-600" />
            </div>
          </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 border border-gray-200 dark:border-gray-700">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Última Sincronización</p>
              <p class="text-2xl font-bold text-green-600">{{ lastSync }}</p>
            </div>
            <div class="h-12 w-12 bg-green-100 dark:bg-green-900/50 rounded-lg flex items-center justify-center">
              <RefreshCw class="h-6 w-6 text-green-600" />
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content Tabs -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="border-b border-gray-200 dark:border-gray-700">
          <nav class="flex space-x-8 px-6">
            <button 
              v-for="tab in tabs" 
              :key="tab.id"
              @click="activeTab = tab.id"
              :class="[
                'py-4 px-1 border-b-2 font-medium text-sm transition-colors',
                activeTab === tab.id 
                  ? 'border-amber-500 text-amber-600 dark:text-amber-400' 
                  : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'
              ]"
            >
              <component :is="tab.icon" class="w-4 h-4 inline mr-2" />
              {{ tab.name }}
            </button>
          </nav>
        </div>

        <div class="p-6">
          <!-- Stock en Vivo Tab -->
          <div v-if="activeTab === 'stock'">
            <div class="flex flex-col sm:flex-row gap-4 mb-6">
              <div class="flex-1">
                <input
                  v-model="stockSearch"
                  type="text"
                  placeholder="Buscar ingrediente..."
                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"
                />
              </div>
              <select 
                v-model="stockLocationFilter"
                class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"
              >
                <option value="">Todas las ubicaciones</option>
                <option value="Restaurante Centro">Restaurante Centro</option>
                <option value="Restaurante Norte">Restaurante Norte</option>
                <option value="Restaurante Sur">Restaurante Sur</option>
                <option value="Obrador Central">Obrador Central</option>
              </select>
              <select 
                v-model="stockStatusFilter"
                class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"
              >
                <option value="">Todos los estados</option>
                <option value="critical">Crítico</option>
                <option value="low">Stock Bajo</option>
                <option value="normal">Normal</option>
              </select>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full">
                <thead>
                  <tr class="border-b border-gray-200 dark:border-gray-700">
                    <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-gray-100">
                      <button @click="sortStock('name')" class="flex items-center gap-1 hover:text-amber-600">
                        Ingrediente <ArrowUpDown class="w-4 h-4" />
                      </button>
                    </th>
                    <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-gray-100">
                      <button @click="sortStock('location')" class="flex items-center gap-1 hover:text-amber-600">
                        Ubicación <ArrowUpDown class="w-4 h-4" />
                      </button>
                    </th>
                    <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-gray-100">
                      <button @click="sortStock('current')" class="flex items-center gap-1 hover:text-amber-600">
                        Stock Actual <ArrowUpDown class="w-4 h-4" />
                      </button>
                    </th>
                    <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-gray-100">Stock Mínimo</th>
                    <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-gray-100">Estado</th>
                    <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-gray-100">Última Actualización</th>
                  </tr>
                </thead>
                <tbody>
                  <tr 
                    v-for="item in filteredStockData" 
                    :key="`${item.name}-${item.location}`"
                    :class="[
                      'border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50',
                      item.status === 'critical' ? 'bg-red-50 dark:bg-red-950/30' : ''
                    ]"
                  >
                    <td class="py-3 px-4">
                      <div class="flex items-center gap-2">
                        <Package class="w-4 h-4 text-gray-400" />
                        <span class="font-medium text-gray-900 dark:text-gray-100">{{ item.name }}</span>
                      </div>
                    </td>
                    <td class="py-3 px-4 text-gray-600 dark:text-gray-400">{{ item.location }}</td>
                    <td class="py-3 px-4">
                      <span :class="[
                        'font-medium',
                        item.status === 'critical' ? 'text-red-600 dark:text-red-400' : 
                        item.status === 'low' ? 'text-amber-600 dark:text-amber-400' : 
                        'text-gray-900 dark:text-gray-100'
                      ]">
                        {{ item.current }}{{ item.unit }}
                      </span>
                    </td>
                    <td class="py-3 px-4 text-gray-600 dark:text-gray-400">{{ item.minimum }}{{ item.unit }}</td>
                    <td class="py-3 px-4">
                      <span :class="[
                        'px-2 py-1 rounded-full text-xs font-medium',
                        item.status === 'critical' ? 'bg-red-100 dark:bg-red-900/50 text-red-800 dark:text-red-200' :
                        item.status === 'low' ? 'bg-amber-100 dark:bg-amber-900/50 text-amber-800 dark:text-amber-200' :
                        'bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-200'
                      ]">
                        {{ item.status === 'critical' ? 'CRÍTICO' : item.status === 'low' ? 'BAJO' : 'NORMAL' }}
                      </span>
                    </td>
                    <td class="py-3 px-4 text-gray-600 dark:text-gray-400">{{ item.lastUpdated }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Consumo Mensual Tab -->
          <div v-if="activeTab === 'consumption'">
            <div class="flex flex-col sm:flex-row gap-4 mb-6">
              <div class="flex-1">
                <input
                  v-model="consumptionSearch"
                  type="text"
                  placeholder="Buscar ingrediente..."
                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"
                />
              </div>
              <select 
                v-model="consumptionMonth"
                class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"
              >
                <option value="2024-01">Enero 2024</option>
                <option value="2024-02">Febrero 2024</option>
                <option value="2024-03">Marzo 2024</option>
              </select>
              <button class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg font-medium flex items-center gap-2">
                <Download class="w-4 h-4" />
                Exportar Excel
              </button>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full">
                <thead>
                  <tr class="border-b border-gray-200 dark:border-gray-700">
                    <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-gray-100">
                      <button @click="sortConsumption('ingredient')" class="flex items-center gap-1 hover:text-amber-600">
                        Ingrediente <ArrowUpDown class="w-4 h-4" />
                      </button>
                    </th>
                    <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-gray-100">
                      <button @click="sortConsumption('location')" class="flex items-center gap-1 hover:text-amber-600">
                        Ubicación <ArrowUpDown class="w-4 h-4" />
                      </button>
                    </th>
                    <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-gray-100">
                      <button @click="sortConsumption('consumed')" class="flex items-center gap-1 hover:text-amber-600">
                        Consumo Total <ArrowUpDown class="w-4 h-4" />
                      </button>
                    </th>
                    <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-gray-100">Promedio Diario</th>
                    <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-gray-100">Tendencia</th>
                  </tr>
                </thead>
                <tbody>
                  <tr 
                    v-for="item in filteredConsumptionData" 
                    :key="`${item.ingredient}-${item.location}`"
                    class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50"
                  >
                    <td class="py-3 px-4">
                      <div class="flex items-center gap-2">
                        <TrendingUp class="w-4 h-4 text-gray-400" />
                        <span class="font-medium text-gray-900 dark:text-gray-100">{{ item.ingredient }}</span>
                      </div>
                    </td>
                    <td class="py-3 px-4 text-gray-600 dark:text-gray-400">{{ item.location }}</td>
                    <td class="py-3 px-4 font-medium text-gray-900 dark:text-gray-100">{{ item.consumed }}{{ item.unit }}</td>
                    <td class="py-3 px-4 text-gray-600 dark:text-gray-400">{{ item.dailyAverage }}{{ item.unit }}</td>
                    <td class="py-3 px-4">
                      <div class="flex items-center gap-1">
                        <component 
                          :is="item.trend === 'up' ? TrendingUp : item.trend === 'down' ? TrendingDown : Minus"
                          :class="[
                            'w-4 h-4',
                            item.trend === 'up' ? 'text-red-500' : 
                            item.trend === 'down' ? 'text-green-500' : 
                            'text-gray-400'
                          ]"
                        />
                        <span :class="[
                          'text-sm',
                          item.trend === 'up' ? 'text-red-600 dark:text-red-400' : 
                          item.trend === 'down' ? 'text-green-600 dark:text-green-400' : 
                          'text-gray-500 dark:text-gray-400'
                        ]">
                          {{ item.trendPercentage }}
                        </span>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { Head } from '@inertiajs/vue3'
import { 
  AlertTriangle, 
  AlertCircle, 
  MapPin, 
  RefreshCw, 
  Package, 
  TrendingUp, 
  TrendingDown,
  Minus,
  ArrowUpDown,
  Download,
  BarChart3,
  Clock
} from 'lucide-vue-next'

// Props from Inertia
const props = defineProps({
  stockData: Array,
  consumptionData: Array,
  lastSyncTime: String
})

// Reactive data
const activeTab = ref('stock')
const showCriticalAlert = ref(false)
const stockSearch = ref('')
const stockLocationFilter = ref('')
const stockStatusFilter = ref('')
const consumptionSearch = ref('')
const consumptionMonth = ref('2024-03')
const stockSortField = ref('name')
const stockSortDirection = ref('asc')
const consumptionSortField = ref('ingredient')
const consumptionSortDirection = ref('asc')

// Mock data (replace with props data in real implementation)
const stockData = ref([
  { id: 1, name: 'Harina 00', location: 'Restaurante Centro', current: 2.5, minimum: 5, unit: 'kg', status: 'critical', lastUpdated: '10:30' },
  { id: 2, name: 'Tomate San Marzano', location: 'Restaurante Norte', current: 8, minimum: 10, unit: 'kg', status: 'low', lastUpdated: '10:25' },
  { id: 3, name: 'Mozzarella', location: 'Restaurante Sur', current: 15, minimum: 8, unit: 'kg', status: 'normal', lastUpdated: '10:20' },
  { id: 4, name: 'Aceite de Oliva', location: 'Obrador Central', current: 3, minimum: 6, unit: 'L', status: 'critical', lastUpdated: '10:15' },
  { id: 5, name: 'Albahaca', location: 'Restaurante Centro', current: 0.5, minimum: 1, unit: 'kg', status: 'critical', lastUpdated: '10:10' }
])

const consumptionData = ref([
  { id: 1, ingredient: 'Harina 00', location: 'Restaurante Centro', consumed: 45, dailyAverage: 1.5, unit: 'kg', trend: 'up', trendPercentage: '+12%' },
  { id: 2, ingredient: 'Harina 00', location: 'Restaurante Norte', consumed: 38, dailyAverage: 1.3, unit: 'kg', trend: 'down', trendPercentage: '-5%' },
  { id: 3, ingredient: 'Harina 00', location: 'Restaurante Sur', consumed: 42, dailyAverage: 1.4, unit: 'kg', trend: 'stable', trendPercentage: '0%' },
  { id: 4, ingredient: 'Tomate San Marzano', location: 'Restaurante Centro', consumed: 28, dailyAverage: 0.9, unit: 'kg', trend: 'up', trendPercentage: '+8%' },
  { id: 5, ingredient: 'Mozzarella', location: 'Restaurante Norte', consumed: 35, dailyAverage: 1.2, unit: 'kg', trend: 'down', trendPercentage: '-3%' }
])

// Computed properties
const tabs = computed(() => [
  { id: 'stock', name: 'Stock en Vivo', icon: Package },
  { id: 'consumption', name: 'Consumo Mensual', icon: BarChart3 }
])

const criticalItems = computed(() => 
  stockData.value.filter(item => item.status === 'critical')
)

const criticalCount = computed(() => criticalItems.value.length)

const lowStockCount = computed(() => 
  stockData.value.filter(item => item.status === 'low').length
)

const lastSync = computed(() => props.lastSyncTime || '10:30')

const filteredStockData = computed(() => {
  let filtered = stockData.value

  if (stockSearch.value) {
    filtered = filtered.filter(item => 
      item.name.toLowerCase().includes(stockSearch.value.toLowerCase())
    )
  }

  if (stockLocationFilter.value) {
    filtered = filtered.filter(item => item.location === stockLocationFilter.value)
  }

  if (stockStatusFilter.value) {
    filtered = filtered.filter(item => item.status === stockStatusFilter.value)
  }

  // Apply sorting
  filtered.sort((a, b) => {
    const aVal = a[stockSortField.value]
    const bVal = b[stockSortField.value]
    const modifier = stockSortDirection.value === 'asc' ? 1 : -1
    
    if (typeof aVal === 'string') {
      return aVal.localeCompare(bVal) * modifier
    }
    return (aVal - bVal) * modifier
  })

  return filtered
})

const filteredConsumptionData = computed(() => {
  let filtered = consumptionData.value

  if (consumptionSearch.value) {
    filtered = filtered.filter(item => 
      item.ingredient.toLowerCase().includes(consumptionSearch.value.toLowerCase())
    )
  }

  // Apply sorting
  filtered.sort((a, b) => {
    const aVal = a[consumptionSortField.value]
    const bVal = b[consumptionSortField.value]
    const modifier = consumptionSortDirection.value === 'asc' ? 1 : -1
    
    if (typeof aVal === 'string') {
      return aVal.localeCompare(bVal) * modifier
    }
    return (aVal - bVal) * modifier
  })

  return filtered
})

// Methods
const sortStock = (field) => {
  if (stockSortField.value === field) {
    stockSortDirection.value = stockSortDirection.value === 'asc' ? 'desc' : 'asc'
  } else {
    stockSortField.value = field
    stockSortDirection.value = 'asc'
  }
}

const sortConsumption = (field) => {
  if (consumptionSortField.value === field) {
    consumptionSortDirection.value = consumptionSortDirection.value === 'asc' ? 'desc' : 'asc'
  } else {
    consumptionSortField.value = field
    consumptionSortDirection.value = 'asc'
  }
}

const createUrgentOrder = () => {
  // Inertia.js navigation to create order page
  console.log('Creating urgent order for critical items')
  showCriticalAlert.value = false
}

// Lifecycle
onMounted(() => {
  // Show critical alert if there are critical items
  if (criticalCount.value > 0) {
    setTimeout(() => {
      showCriticalAlert.value = true
    }, 1000)
  }
})
</script>

<style scoped>
/* Additional custom styles if needed */
</style>