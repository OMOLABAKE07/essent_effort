<template>
    <div>
        <div class="main-card card">
            <div class="card-body">
             <div v-if="errors.length" class=" alert alert-danger alert-dismissible col-md-12">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <div class="alert alert-danger shadow-sm">
                    <ul>
                        <li v-for="(err, i) in errors" :key="i">{{err.error}}</li>
                    </ul>

                </div>
            </div>
                 <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                <form action="" @submit.prevent="uploadMinistryStaffData" enctype="multipart/form-data">
                    <h4 class="text-center mb-2">Step 1</h4>
                        <h5>Select Ministry Staff Type</h5>
                    <div class="border-bottom py-4">
                        <div class="row">
                            <div class="col-md-12 my-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Ministry Staff Type</span>
                                    </div>
                                    <select name="" class="form-control custom-select" required="" v-model="form.staff_type" @change="checkIfZonal">
                                    <option value="">--Select--</option>
                                    <option value="administrative">Administrative</option>
                                    <option value="zonal">Zonal</option>
                                    </select>
                                </div>
                             </div>
                            <div class="col-md-12 my-2" v-if="form.staff_type == 'zonal'">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Zonal lga</span>
                                    </div>
                                    <select name="" class="form-control custom-select" required="" v-model="form.zonal_lga_id">
                                    <option value="">--Select zonal Type--</option>
                                    <option v-for="(z, index) in all_states_lga" :key="index" :value="z.state_id">{{z.lganame}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="row border-bottom">
                            <div class="text-center p-3 col-md-6 border-right">
                                <h4 class="">Step 2</h4>
                                <div class="py-2">
                                    <button type="button" class="btn btn-success" @click.prevent="downloadCsv" :disabled="!form.staff_type || (form.staff_type == 'zonal' && !form.zonal_lga_id )  "><i class="fa fa-download mr-2"></i> Download  template</button>
                                </div>
                            </div>
                            <div class="text-center p-3 col-md-6 ">
                                <div class="custom-file" style="display:none !important">
                                    <input type="file" class="custom-file-input" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01"
                                        @change="onFileChange" :accept="fileType" ref="myFile"
                                    >
                                    <label class="custom-file-label" for="inputGroupFile01"></label>
                                </div>
                                <h4 class="">Step 3</h4>
                                <div class="py-2">
                                    <button class="btn btn-info" @click.prevent="selectFile"><i class="fa fa-upload mr-2"></i> Upload data</button>
                                      <p style="margin-bottom: 2px !important">{{fileName}}</p>
                                    <p class="text-danger text-small" v-if="(fileName != '') && (fileExt !== 'vnd.openxmlformats-officedocument.spreadsheetml.sheet')">
                                        *Only Excel (.Xslx) files are allowed
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="container py-0 pt-2 text-right">
                            <button class="btn text-warning" @click.prevent="closeMe">Cancel</button>
                            <button class="btn text-white btn-warning"  :disabled="(fileName == '') || (fileExt !== 'vnd.openxmlformats-officedocument.spreadsheetml.sheet')" type="submit">Upload</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</template>
<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import vSelect from 'vue-select'

export default {
    props:['my_modal', 'school_type'],
    components: {
        VueElementLoading,
        'v-select': vSelect,
    },
    data() {
        return {
            form: {},
            loading:false,
            fileName: '',
            fileExt: '',
            fileType: '',
            file: '',
            errors: [],
            all_states_lga: [],
        }
    },
    methods: {
        fetchMoestLgas() {
            axios.get(this.route('api.get_moest_lga'))
            .then(res => {
                this.all_states_lga = res.data;
            })
        },
        checkSchoolClassDesc(data) {
            this.loading = true;
            axios.post(this.route("core.users.teachers.check_school_class"),data)
              .then(res => {
                   this.sch_n = data.name
                    this.form.school_id = data.id;
                }).catch(err => {
                    let url = this.route('core.structure.school.manage.class', {school_id: data.id})
                    this.$swal({
                        icon: 'error',
                        title: 'Error...',
                        html: "Selected school does'nt have a school class! <p>Click the button below to add</p>",
                         showCloseButton: false,
                        showCancelButton: false,
                        focusConfirm: false,
                        confirmButtonText:
                            `<a href="${url}" class="text-white">Add school class</a> `,
                        confirmButtonAriaLabel: 'Add school class',
                    })

                    this.sch_n = null
                    this.form.school_id = null;
                }).finally(() => {this.loading = false})
        },
        downloadCsv() {
            axios({
                    url: this.route("core.users.ministry_staff.downloadCsv"),
                    method: 'post',
                    data: {
                        payload: this.form,
                    },
                    responseType: 'blob',
                }).then((response) => {
                     var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                     var fileLink = document.createElement('a');

                     fileLink.href = fileURL;
                     fileLink.setAttribute('download', 'ministry_file.xlsx');
                     document.body.appendChild(fileLink);

                     fileLink.click();
                });
        },
        uploadMinistryStaffData(){
            this.loading = true;
            let form = new FormData()
            form.append('file', this.file)
            axios({
                url: this.route('core.users.ministry_staff.uploadMultiple'),
                method: 'post',
                data: form
            })
            .then((response) => {
                if(response.status == 205){
                    this.errors = response.data;
                        this.$swal({
                        icon: 'error',
                        title: 'Error...',
                        html: "Invalid data uploaded. ",
                    });
                }
                else {
                    switch (response.status) {
                        case 202:
                            this.errors = response.data
                                this.$swal({
                                icon: 'error',
                                title: 'Error...',
                                html: "Unable to upload. Duplicate entry detected",
                            });
                            break;
                        case 204:
                            this.$swal({
                                icon: 'error',
                                title: 'Error...',
                                html: "Unable to upload.Check uploaded excel file to make sure one of the staff details is not left empty!",
                            });
                            break;
                        default:
                            this.$emit('multiple-teacher-created');
                            toastr.success("Ministry Staff uploaded Successfully");
                            this.closeMe();
                            break;
                    }

                }
            })
            .catch((err) => {
                if(err.response.data.message) {
                    swal("Error", err.response.data.message, "error");
                }
                else {
                    this.$swal("Error", err.response.data.error, "error");
                }

            }).finally(() => this.loading = false);
        },

        onFileChange(e) {
            const file = e.target.files[0];
            const splittedFileType = file.type.split('/')[0];
            const splittedFileExt = file.type.split('/')[1];
            this.fileType = splittedFileType;
            this.fileExt = splittedFileExt;
            this.fileName = file.name;
            this.file = file
        },

        selectFile(){
            const elem = this.$refs.myFile;
            elem.click();
        },

        closeMe() {
            this.my_modal.hide("upload-teacher");
        },

    },
    mounted() {
        this.fetchMoestLgas()
    },
}
</script>
