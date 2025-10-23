<template>
    <div class="flex justify-center w-full">
        <div>
            <div class="text-center mb-10">
                <Logo />
            </div>
            <div class="main-content-section bg-white rounded-base space-y-3 max-w-md w-full p-7 dark:bg-slate-800 dark:text-white">
                <div class="text-base-lg">{{$t("Site is under maintenance")}}</div>
                <div class="text-base-sm" v-html="config.offlineMessage"></div>
                <div class="text-center">
                    <BaseButton @click="handleOpenAccessCodeModal">{{$t('Access Site')}}</BaseButton>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { mapState } from 'pinia';
import { useAppStore } from '@/store/app';
import { useActionStore } from '@/store/action'
import Logo from '@/components/utilities/Logo.vue';
import BaseButton from '@/components/inputs/BaseButton.vue'
import AccessCodeModal from '@/components/modals/AccessCodeModal.vue';

export default {
    components: { BaseButton, Logo },
    props: ['data', 'params', 'position'],
    computed: {
        ...mapState(useAppStore, ['config']),
        ...mapState(useActionStore, ['samePage'])
    },
    watch: {
        samePage(){
			window.location.href = window.siteConfig.siteUrl
		}
    },
    methods: {
        handleOpenAccessCodeModal(){
            this.$dialog.open(AccessCodeModal, {
                props:{
                    header: this.$t('Enter Access Code'),
                    class: 'p-dialog-xs',
                    modal: true,
                    dismissableMask: true,
                    draggable: false
                }
            })
        }
    }
}
</script>