<!-- components/BusSeatLayout.vue -->
<template>
  <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
    <h2 class="text-xl font-bold text-gray-800 mb-4">{{ title }}</h2>
    
    <!-- Legend -->
    <div class="flex flex-wrap gap-4 mb-6 p-4 bg-gray-50 rounded-lg">
      <div class="flex items-center gap-2">
        <div class="w-8 h-8 bg-green-500 rounded border-2 border-green-600"></div>
        <span class="text-sm text-gray-700">Tersedia</span>
      </div>
      <div v-if="isSelectable" class="flex items-center gap-2">
        <div class="w-8 h-8 bg-blue-500 rounded border-2 border-blue-600"></div>
        <span class="text-sm text-gray-700">Dipilih</span>
      </div>
      <div class="flex items-center gap-2">
        <div class="w-8 h-8 bg-gray-400 rounded border-2 border-gray-500"></div>
        <span class="text-sm text-gray-700">Terisi</span>
      </div>
    </div>

    <!-- Selected Seats Info (only in booking mode) -->
    <div v-if="isSelectable && localSelectedSeats.length > 0" class="mb-4 p-4 bg-blue-50 border-2 border-blue-200 rounded-lg">
      <p class="font-semibold text-blue-800 mb-2">Kursi yang Dipilih ({{ localSelectedSeats.length }}):</p>
      <div class="flex flex-wrap gap-2">
        <span
          v-for="seat in localSelectedSeats"
          :key="seat"
          class="px-3 py-1 bg-blue-500 text-white rounded-full text-sm font-semibold"
        >
          {{ seat }}
        </span>
      </div>
    </div>

    <!-- Bus Layout Container -->
    <div class="bg-gradient-to-b from-gray-100 to-gray-200 rounded-2xl p-6 shadow-inner">
      <!-- Driver Section -->
      <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 bg-red-600 rounded-lg flex items-center justify-center shadow-md">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </div>
          <span class="text-sm font-semibold text-gray-700">Supir</span>
        </div>
        <div class="text-sm text-gray-600 font-semibold">
          <span v-if="isSelectable">{{ localSelectedSeats.length }} / {{ maxSeatsSelectable }} dipilih</span>
          <span v-else>{{ bookedSeats.length }} / {{ capacity }} terisi</span>
        </div>
      </div>

      <!-- Seats Grid -->
      <div class="space-y-3">
        <div
          v-for="row in totalRows"
          :key="row"
          class="grid grid-cols-5 gap-3"
        >
          <!-- Left Side (2 seats) -->
          <button
            v-for="col in 2"
            :key="`${row}-${col}`"
            @click="toggleSeat(getSeatNumber(row, col))"
            :disabled="!isSelectable || isBooked(getSeatNumber(row, col)) || (!isSeatSelected(getSeatNumber(row, col)) && localSelectedSeats.length >= maxSeatsSelectable)"
            :class="getSeatClass(getSeatNumber(row, col))"
            class="aspect-square rounded-lg font-bold text-sm transition-all duration-200 border-2 shadow-sm disabled:cursor-not-allowed"
            :style="isSelectable && !isBooked(getSeatNumber(row, col)) && !isSeatSelected(getSeatNumber(row, col)) && localSelectedSeats.length < maxSeatsSelectable ? 'cursor: pointer;' : ''"
          >
            {{ getSeatNumber(row, col) }}
          </button>

          <!-- Aisle (corridor) -->
          <div class="flex items-center justify-center">
            <div class="h-full w-1 bg-gray-300 rounded"></div>
          </div>

          <!-- Right Side (2 seats) -->
          <button
            v-for="col in [3, 4]"
            :key="`${row}-${col}`"
            @click="toggleSeat(getSeatNumber(row, col))"
            :disabled="!isSelectable || isBooked(getSeatNumber(row, col)) || (!isSeatSelected(getSeatNumber(row, col)) && localSelectedSeats.length >= maxSeatsSelectable)"
            :class="getSeatClass(getSeatNumber(row, col))"
            class="aspect-square rounded-lg font-bold text-sm transition-all duration-200 border-2 shadow-sm disabled:cursor-not-allowed"
            :style="isSelectable && !isBooked(getSeatNumber(row, col)) && !isSeatSelected(getSeatNumber(row, col)) && localSelectedSeats.length < maxSeatsSelectable ? 'cursor: pointer;' : ''"
          >
            {{ getSeatNumber(row, col) }}
          </button>
        </div>
      </div>

      <!-- Back of the bus -->
      <div class="mt-6 flex justify-center">
        <div class="px-6 py-2 bg-gray-300 rounded-full text-xs font-semibold text-gray-600">
          Bagian Belakang Bus
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  capacity: {
    type: Number,
    required: true
  },
  bookedSeats: {
    type: Array,
    default: () => []
  },
  isSelectable: {
    type: Boolean,
    default: false
  },
  maxSeatsSelectable: {
    type: Number,
    default: 1
  },
  modelValue: {
    type: Array,
    default: () => []
  },
  title: {
    type: String,
    default: 'Denah Kursi Bus'
  }
})

const emit = defineEmits(['update:modelValue'])

// Local state for selected seats
const localSelectedSeats = ref([...props.modelValue])

// Calculate total rows (4 seats per row)
const totalRows = computed(() => Math.ceil(props.capacity / 4))

// Generate seat number based on row and column
const getSeatNumber = (row, col) => {
  const seatIndex = (row - 1) * 4 + col
  return seatIndex <= props.capacity ? seatIndex : null
}

// Check if seat is booked
const isBooked = (seatNumber) => {
  if (!seatNumber) return true
  return props.bookedSeats.includes(seatNumber) || props.bookedSeats.includes(String(seatNumber))
}

// Check if seat is selected
const isSeatSelected = (seatNumber) => {
  if (!seatNumber) return false
  return localSelectedSeats.value.includes(seatNumber) || localSelectedSeats.value.includes(String(seatNumber))
}

// Get seat CSS class based on status
const getSeatClass = (seatNumber) => {
  if (!seatNumber || seatNumber > props.capacity) {
    return 'invisible'
  }
  
  if (isBooked(seatNumber)) {
    return 'bg-gray-400 border-gray-500 text-white cursor-not-allowed'
  }
  
  if (isSeatSelected(seatNumber)) {
    return 'bg-blue-500 border-blue-600 text-white hover:bg-blue-600'
  }
  
  if (props.isSelectable) {
    if (localSelectedSeats.value.length >= props.maxSeatsSelectable) {
      return 'bg-green-300 border-green-400 text-gray-700 cursor-not-allowed'
    }
    return 'bg-green-500 border-green-600 text-white hover:bg-green-600 hover:scale-105'
  }
  
  return 'bg-green-500 border-green-600 text-white'
}

// Toggle seat selection
const toggleSeat = (seatNumber) => {
  if (!props.isSelectable || !seatNumber || isBooked(seatNumber)) return
  
  const seatStr = String(seatNumber)
  const index = localSelectedSeats.value.findIndex(s => String(s) === seatStr)
  
  if (index > -1) {
    // Deselect seat
    localSelectedSeats.value.splice(index, 1)
  } else {
    // Select seat if not at max
    if (localSelectedSeats.value.length < props.maxSeatsSelectable) {
      localSelectedSeats.value.push(seatNumber)
    }
  }
  
  // Emit update
  emit('update:modelValue', localSelectedSeats.value)
}

// Watch for external changes
watch(() => props.modelValue, (newValue) => {
  localSelectedSeats.value = [...newValue]
})

// Watch for maxSeatsSelectable changes
watch(() => props.maxSeatsSelectable, (newMax) => {
  if (localSelectedSeats.value.length > newMax) {
    localSelectedSeats.value = localSelectedSeats.value.slice(0, newMax)
    emit('update:modelValue', localSelectedSeats.value)
  }
})
</script>