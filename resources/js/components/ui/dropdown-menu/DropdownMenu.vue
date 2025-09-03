<script setup>
import { computed } from 'vue';

const emits = defineEmits(['update:modelValue']);

const props = defineProps({
    label: String,
    name: String,
    length: {
        default: 6,
        type: Number
    },
    nonvalueitem: String,
    items: Array,
    valueKey: String,
    itemKey: String,
    selected: String,
    error: {
        type: Boolean,
        default: false
    },
    errorMessage: {
        type: String,
        default: ''
    }
});
</script>

<style>
    .is-invalid {
        border: 1px solid #ff4c51 !important;
    }
    .err-message {
        color: #ff4c51 !important;
        margin-top: 5px;
        margin-left: 14px;
        font-size: 0.875rem;
        display: block;
    }
</style>

<template>
    <div :class="`col-md-${length}`">
        <div class="form-floating form-floating-outline">
            <select
                @change="emits('update:modelValue', $event.target.value)"
                :name="name"
                :class="['form-select', { 'is-invalid': error }]"
            >
                <option value="">{{ nonvalueitem }}</option>
                <option v-for="item in items" :selected="item[valueKey] == selected" :key="item.id" :value="item[valueKey]">{{ item[itemKey] }}</option>
            </select>
            <label>{{ label }}</label>
        </div>
        <p v-if="error" class="err-message">{{ errorMessage[0] || 'This field is required' }}</p>
    </div>
</template>
