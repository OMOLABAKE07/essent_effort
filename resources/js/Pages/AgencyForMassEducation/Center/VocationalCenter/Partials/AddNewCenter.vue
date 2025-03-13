<template>
    <div class="main-card card">
        <form @submit.prevent="addCentre">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Centre Name</span>
                            </div>
                            <input type="text" class="form-control" v-model="newCentre.center_name"
                                placeholder="Enter centre name">
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Type</span>
                            </div>
                            <select v-model="newCentre.center_type" class="form-control">
                                <option value="" disabled>Select Type</option>
                                <option value="public">Public</option>
                                <option value="private">Private</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
						<h5>Center Logo</h5>
						<div class="mb-3">
						<img
							v-if="newCentre.center_logo"
							:src="newCentre.center_logo"
							style="max-width: 100%; max-height: 170px"
						/>
						</div>

						<UploadPassport
						:formTitle="formTitle"
						:imgType="imgType"
						v-on:imgData="getImgData($event)"
						/>
					</div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Local Government</span>
                            </div>
                            <select class="form-control" v-model="newCentre.lga_id">
                                <option value="" disabled>Select Local Government</option>
                                <option v-for="lg in lgas" :key="lg.id" :value="lg.id">
                                    {{ lg.name }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Centre Type</span>
                            </div>
                            <select class="form-control" v-model="newCentre.center_type_id">
                                <option value="" disabled>Select Centre Type</option>
                                <option v-for="type in centerTypes" :key="type.id" :value="type.id">
                                    {{ type.name }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <h6>Centre Head Details</h6>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">First Name</span>
                            </div>
                            <input type="text" class="form-control" v-model="newCentre.head_fname"
                                placeholder="Enter first name">
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Middle Name</span>
                            </div>
                            <input type="text" class="form-control" v-model="newCentre.head_mname"
                                placeholder="Enter middle name">
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Last Name</span>
                            </div>
                            <input type="text" class="form-control" v-model="newCentre.head_lname"
                                placeholder="Enter last name">
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Email</span>
                            </div>
                            <input type="email" class="form-control" v-model="newCentre.head_email"
                                placeholder="Enter email">
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Phone Number</span>
                            </div>
                            <input type="tel" class="form-control" v-model="newCentre.head_phone"
                                placeholder="Enter phone number">
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Sex</span>
                            </div>
                            <select v-model="newCentre.sex" class="form-control">
                                <option value="" disabled>Select Sex</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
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
import axios from 'axios';
import UploadPassport from "./UploadPassport.vue";
export default {
    props: {
        my_modal: Object
    },
    components: {
        VuePerfectScrollbar,
        VueElementLoading,
		UploadPassport,
    },
    data() {
        return {
            loading: false,
            lgas: [],
            centerTypes: [],
            newCentre: {
                center_name: '',
                center_type: '',
                center_logo: '',
                lga_id: '',
                center_type_id: '',
                head_fname: '',
                head_mname: '',
                head_lname: '',
                head_email: '',
                head_phone: '',
                sex: '',
            },
            selectedFile: null,
            selectedFileName: '',
			formTitle: "Logo",
			imgType: "image/x-png,image/gif,image/jpeg",


        };
    },
    methods: {
        handleFileUpload(event) {
            const file = event.target.files[0];
            if (file) {
                if (!file.type.startsWith('image/')) {
                    toastr.error("Please select an image file", "Validation Error");
                    return;
                }
                this.selectedFile = file;
                this.selectedFileName = file.name;
                this.newCentre.center_logo = URL.createObjectURL(file);
            } else {
                this.selectedFileName = '';
                this.newCentre.center_logo = '';
            }
        },
		getImgData(data) {
			this.newCentre.center_logo = data;
		},

		getLgas() {
			axios
				.get("/api/moest/lgas")
				.then((res) => {
					this.lgas = res.data;
				})
				.catch((err) => { })
				.finally(() => { });
		},

		getLgas() {
			axios
				.get("/api/moest/lgas")
				.then((res) => {
					this.lgas = res.data;
				})
				.catch((err) => { })
				.finally(() => { });
		},
        async addCentre() {
            this.loading = true;
			this.this.newCentre.center_type_id = 2;
            try {
                const formData = new FormData();
                formData.append('center_name', this.newCentre.center_name);
                formData.append('center_type', this.newCentre.center_type);
                formData.append('lga_id', this.newCentre.lga_id);
                formData.append('center_type_id', this.newCentre.center_type_id);
                formData.append('head_fname', this.newCentre.head_fname);
                formData.append('head_mname', this.newCentre.head_mname);
                formData.append('head_lname', this.newCentre.head_lname);
                formData.append('head_email', this.newCentre.head_email);
                formData.append('head_phone', this.newCentre.head_phone);
                formData.append('sex', this.newCentre.sex);

                const response = await axios.post('/api/centers', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                });

                toastr.success("Centre added successfully", "Success");
                this.$emit("new_centre_created", response.data.center);
                this.my_modal.hide("add-new-centre");

                // Reset form
                this.newCentre = {
                    center_name: '',
                    center_type: '',
                    center_logo: '',
                    lga_id: '',
                    center_type_id: '',
                    head_fname: '',
                    head_mname: '',
                    head_lname: '',
                    head_email: '',
                    head_phone: '',
                    sex: '',
                };
                this.selectedFile = null;
                this.selectedFileName = '';
                const fileInput = this.$el.querySelector('input[type="file"]');
                if (fileInput) fileInput.value = '';

            } catch (error) {
                if (error.response && error.response.data.errors) {
                    Object.values(error.response.data.errors).forEach(err => {
                        toastr.error(err[0], "Validation Error");
                    });
                } else {
                    toastr.error("An error occurred while adding the centre", "Error");
                }
            } finally {
                this.loading = false;
            }
        }
    },
    beforeDestroy() {
        if (this.newCentre.center_logo && this.newCentre.center_logo.startsWith('blob:')) {
            URL.revokeObjectURL(this.newCentre.center_logo);
        }
    }
};
</script>

<style scoped>
/* Styles remain unchanged */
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

h6 {
    font-weight: bold;
    margin-bottom: 10px;
}

.text-muted {
    font-size: 0.875rem;
}

.file-input-hidden {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    border: 0;
}

.file-name-display {
    background-color: #fff;
    color: #495057;
    border: 1px solid #ced4da;
    border-left: none;
    display: flex;
    align-items: center;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    line-height: 1.5;
    flex: 1 1 auto;
    cursor: pointer;
    transition: background-color 0.3s;
}

.file-name-display:hover {
    background-color: #f8f9fa;
}
</style>