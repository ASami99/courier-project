<script setup>
import { ref, watch, computed } from 'vue';

const props = defineProps({
    label: String,
    type: String,
    name: String,
    placeholder: String,
    modelValue: String,
    length: {
        default: 6,
        type: Number
    },
    isTextArea: {
        type: Boolean,
        default: false
    },
    error: {
        type: Boolean,
        default: false
    },
    errorMessage: {
        type: String,
        default: ''
    }
});

const emits = defineEmits(['update:modelValue', 'focus', 'blur']);

const value = ref(props.modelValue || '');

watch(() => props.modelValue, (newValue) => {
    value.value = newValue || '';
});

const handleInput = (event) => {
    value.value = event.target.value;
    emits('update:modelValue', event.target.value);
};

const handleFocus = (event) => {
    emits('focus', event);
};

const handleBlur = (event) => {
    emits('blur', event);
};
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
    .message {
        color: white;
    }
</style>

<template>
    <div :class="`col-md-${length}`" v-if="!isTextArea">
        <div class="form-floating form-floating-outline">
            <input
                :value="value"
                @input="handleInput"
                @focus="handleFocus"
                @blur="handleBlur"
                :type="type"
                :name="name"
                :class="['form-control', { 'is-invalid': error }]"
                :placeholder="placeholder"
            >
            <label>{{ label }}</label>
        </div>
        <p v-if="error" class="message err-message">{{ errorMessage[0] || 'This field is required' }}</p>
    </div>
    <div class="col-md-12" v-else>
        <div class="form-floating form-floating-outline">
            <textarea
                :value="value"
                @input="handleInput"
                @focus="handleFocus"
                @blur="handleBlur"
                :name="name"
                :class="['form-control', { 'is-invalid': error }]"
                :placeholder="placeholder"
            ></textarea>
            <label>{{ label }}</label>
        </div>
        <p v-if="error" class="message err-message">{{ errorMessage[0] || 'This field is required' }}</p>
    </div>
</template>
