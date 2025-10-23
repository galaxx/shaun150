<template>
    <div class="w-full" :class="divClasses">
        <SelectPrimevue v-model="value" fluid :emptyMessage="emptyMessage ? emptyMessage : $t('No results found')" :invalid="error" v-bind="selectAttrs" @change="handleOnChange($event)" @filter="handleFilter($event)" @before-show="handleBeforeShow($event)" @show="handleShow($event)" />
        <small v-if="error" class="p-error">{{error}}</small>
    </div>
</template>

<script>
import SelectPrimevue from 'primevue/select';

export default {
    inheritAttrs: false,
    components: { SelectPrimevue },
    props: {
        modelValue: {
			type: [String, Number, Object],
			default: null
		},
        error: {
            type: String,
			default: null
		},
        emptyMessage: {
            type: String,
            default: ''
        }
    },
    data(){
        return {
            value: this.modelValue
        }
    },
    computed: {
        divClasses() {
            return this.$attrs.class || '';
        },
        selectAttrs() {
            const rest = { ...this.$attrs };
            delete rest.class;
            return rest;
        }
    },
    watch:{
        modelValue(newValue){
            this.value = newValue
        }
    },
    methods: {
        handleOnChange(event) {
            this.value = event.value;
            this.$emit('update:modelValue', event.value);
            this.$emit('change', event.value);
        },
        handleFilter(event){
            this.$emit('filter', event);
        },
        handleShow(event){
            this.$emit('show', event);
        },
        handleBeforeShow(event){
            this.$emit('before-show', event);
        }
    },
    emits: ['update:modelValue', 'change', 'filter', 'show', 'before-show']
}
</script>