<template>
    <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <form @submit.prevent="updateBatch">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Name:</span>
                            </div>
                            <input type="text" class="form-control" v-model="form.name">
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Status</span>
                            </div>
                            <select class="form-control custom-select" v-model="form.status">
                                <option value="">-- choose --</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Is Current</span>
                            </div>
                            <select class="form-control custom-select" v-model="form.is_current">
                                <option value="">-- choose --</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm" :disabled="loading">
                    <span v-if="loading">Updating...</span>
                    <span v-else>Update</span>
                </button>
            </div>
        </form>
    </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";

export default {
    props: {
        my_modal: Object,
        batchData: {
            type: Object,
            required: true // The parent component must pass the batch data
        }
    },
    components: {
        VueElementLoading,
        toastr

    },
    data() {
        return {
            form: {
                name: '',
                status: '',
                is_current: ''

            },
            loading: false
        };
    },
    watch: {
        // Whenever the batchData prop changes, update the form data
        batchData: {
            immediate: true,
            handler(newValue) {
                if (newValue) {
                    this.form = { ...newValue }; // Clone the prop into the form
                }
            }
        }
    },
    methods: {
        updateBatch() {
            this.loading = true;
            // axios.put(`/api/ogun-teach-batches/${this.form.id}`, this.form)
            axios.post(`/ogun_teach/admin/setup/edit-setup/${this.form.id}`, this.form)

                .then(res => {
                    toastr['success'](res.data.message || 'Batch updated successfully');
                    
                    this.$emit('batch-updated', res.data);
                    this.$inertia.visit('/ogun_teach/admin/setup');

                    this.closeMe();
                })
                .catch(err => {
                    this.loading = false;
                    toastr['error'](err.response.data.message || 'Error updating batch.');
                });
        },

        closeMe() {
            this.my_modal.hide("edit-card");
        }
    }
};
</script>

<style scoped></style>
