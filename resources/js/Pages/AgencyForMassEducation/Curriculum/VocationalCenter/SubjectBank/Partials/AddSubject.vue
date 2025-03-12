<template>
    <div class="main-card card">
        <form @submit.prevent="addSubject">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Subject name</span>
                            </div>
                            <input type="text"
                                class="form-control"
                                v-model="newSubject.subject_name"
                                placeholder="input subject name here">
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Select status</span>
                            </div>
                            <select v-model="newSubject.subject_status" class="form-control">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-block text-right card-footer col-md-12">
                        <button type="submit" class="btn btn-success">Add</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";

export default {
    props: {
        my_modal: Object
    },
    components: {
        VuePerfectScrollbar,
        VueElementLoading,
    },
    data() {
        return {
            loading: false,
            newSubject: {
                subject_name: '',
                subject_status: 'Active',
                subject_order: 0,
                terms: []
            }
        };
    },
    methods: {
        addSubject() {
            this.loading = true;

            if (!this.newSubject.subject_name) {
                toastr.error("Please enter a subject name", "Validation Error");
                this.loading = false;
                return;
            }

            // Simulate API call with timeout
            setTimeout(() => {
                const newSubject = {
                    id: Date.now(), // Generate a unique ID for the new subject
                    subject_name: this.newSubject.subject_name,
                    subject_status: this.newSubject.subject_status,
                    subject_order: this.newSubject.subject_order,
                    terms: this.newSubject.terms
                };

                toastr.success("Subject added successfully", "Success");
                this.$emit("subject_created", newSubject);
                this.my_modal.hide("add-subject");

                // Reset form
                this.newSubject.subject_name = '';
                this.newSubject.subject_status = 'Active';
                this.loading = false;
            }, 1000);
        }
    }
};
</script>

<style scoped>
.btn-success {
    background-color: #28a745 !important;
    border-color: #28a745 !important;
}

.input-group-text {
    background-color: #e9ecef;
    border: 1px solid #ced4da;
}

.form-control {
    border: 1px solid #ced4da;
}
</style>
