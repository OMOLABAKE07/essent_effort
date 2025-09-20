<template>
    <div class="main-card card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <form @submit.prevent="handleSubmit">
            <div class="form-group">
                <label for="file">Select Excel File (.xlsx, .xls)</label>
                <input type="file" id="file" accept=".xlsx,.xls" @change="handleFileChange" required />
            </div>
            <div class="d-md-flex justify-content-md-end">
                <button type="submit" :disabled="isLoading" class="btn btn-primary">
                    {{ isLoading ? 'Uploading...' : 'Upload' }}
                </button>
            </div>
        </form>

        <!-- Success Message -->
        <div v-if="successMessage" class="alert alert-success text-center">
            {{ successMessage }}
            <ul v-if="errors.length">
                <li v-for="(error, index) in errors" :key="index" class="error-item">
                    {{ error }}
                </li>
            </ul>
        </div>

    </div>
</template>
<script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import vSelect from "vue-select";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
    faCalendarAlt,
    faAngleDown,
    faStar,
    faAngleUp,
    faTh,
    faBusinessTime,
    faArrowLeft,
    faArrowRight,
    faCog,
    faDotCircle,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
    faAngleDown,
    faCalendarAlt,
    faStar,
    faAngleUp,
    faTh,
    faBusinessTime,
    faCog,
    faArrowLeft,
    faArrowRight,
    faDotCircle
);
export default {
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        VueMask,
        ImageUpload,
        VueElementLoading,
        "v-select": vSelect,
    },
    props: ["my_modal", "data", "staff_no"],
    data() {
        return {
            file: null,
            isLoading: false,
            successMessage: '',
            errorMessage: '',
            errors: [],
        };
    },

    methods: {
        handleFileChange(event) {
            this.file = event.target.files[0];
            this.successMessage = '';
            this.errorMessage = '';
            this.errors = [];
        },
        async handleSubmit() {
            if (!this.file) {
                this.errorMessage = 'Please select a file to upload.';
                return;
            }

            this.isLoading = true;
            const formData = new FormData();
            formData.append('file', this.file);

            try {
                const response = await axios.post(
                    route("staff_transfer.UploadTeacherTransfer"),
                    formData,
                    {
                        headers: {
                            'Content-Type': 'multipart/form-data',
                        },
                    }
                );

                this.successMessage = response.data.message;
                toastr.success(response.data.message);

                if (response.data.errors && Array.isArray(response.data.errors)) {
                    response.data.errors.forEach(err => {
                        toastr.error(err);
                    });
                }

                this.file = null;
                this.$refs.fileInput.value = '';
            } catch (error) {

                // toastr.error("An error occurred while uploading the file.");

            } finally {
                this.isLoading = false;
            }
        },

        closeMe() {
            this.my_modal.hide("upload-teacher-transfer");
        },



    },
    mounted() {

    },
};
</script>
<style scoped>
.v-select {
    background-color: white !important;
}

.teacher-transfer-upload {
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.form-group input[type="file"] {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.btn {
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.btn:disabled {
    background-color: #6c757d;
    cursor: not-allowed;
}

.alert {
    margin-top: 20px;
    padding: 15px;
    border-radius: 4px;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
}

.error-item {
    color: #721c24;
    margin-top: 5px;
}
</style>