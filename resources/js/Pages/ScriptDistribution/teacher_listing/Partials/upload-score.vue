<template>
    <div>
        <div class="main-card card">
             <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
             />
            <div class="card-body">
                 <div v-if="errors.length" class=" alert alert-danger alert-dismissible col-md-12">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <div class="alert alert-danger shadow-sm">
                    <ul>
                        <li v-for="(err, i) in errors" :key="i">{{err.error}}</li>
                    </ul>
                </div>
            </div>
                <form action="" @submit.prevent="uploadResult" enctype="multipart/form-data">

                    <div class="my-3">
                        <div class="row">
                            <div class="text-center p-3 col-md-12 ">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01"
                                        @change="onFileChange" :accept="fileType" ref="myFile"
                                    >
                                    <label class="custom-file-label" for="inputGroupFile01"></label>
                                </div>
                                <!-- <h4 class="">Step 3</h4> -->
                                <div class="py-2">
                                    <!-- <button class="btn btn-info" @click.prevent="selectFile"><i class="fa fa-upload mr-2"></i> Upload student data</button> -->
                                      <p style="margin-bottom: 2px !important">{{fileName}}</p>
                                    <p class="text-danger text-small" v-if="(fileName != '') && (fileExt !== 'vnd.openxmlformats-officedocument.spreadsheetml.sheet')">
                                        *Only Excel (.Xslx) files are allowed
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="container py-0 pt-2 text-right">
                            <button class="btn text-warning" @click.prevent="closeMe">Cancel</button>
                            <button class="btn text-white btn-success"  :disabled="(fileName == '') || (fileExt !== 'vnd.openxmlformats-officedocument.spreadsheetml.sheet')" type="submit">Upload</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
<script>

import toastr from "toastr";
import vSelect from 'vue-select'
import VueElementLoading from "vue-element-loading";

export default {
    props:['my_modal', 'lgas', 'school_type'],
    components: {
        'v-select': vSelect,VueElementLoading
    },
    data() {
        return {
            form: {},
            sch_n: '',
            upload_stats:false,
            schools: [],
            classess: [],
            fileName: '',
            fileExt: '',
            fileType: '',
            file: '',
            loading: false,
            errors:[],
        }
    },
    methods: {
        showSch(data) {
            this.sch_n = data.name
            this.form.school_id = data.id;
        },
        downloadStudentsTemplate() {
            this.loading = true;
            axios({
                    url: this.route("core.users.students.downloadCsv"),
                    method: 'post',
                    data: {
                        data: this.form,
                    },
                    responseType: 'blob',
                }).then((response) => {
                    if (response.status == 260) {
                         return   this.$swal({
                                icon: 'error',
                                title: 'Error...',
                                html: "Selected class doesnt have a class arm",
                            });
                    }
                     var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                     var fileLink = document.createElement('a');

                     fileLink.href = fileURL;
                     fileLink.setAttribute('download', 'student_file.xlsx');
                     document.body.appendChild(fileLink);

                     fileLink.click();
                }).catch(() =>{})
                .finally(() => this.loading= false);
        },
        closeMe() {
            this.my_modal.hide("upload-score");
        },
        getSchool(filters=null){
            this.loading = true
            let uri = this.route('core.structure.school.get')
            axios
                .post(uri, { filters: filters })
                .then((res) => {
                this.schools = res.data.data;
                })
                .catch((err) => {
                })
                .finally(() => {
                this.loading = false
                })
        },
        showSchoolInfo(data) {
            this.form.school_id = data.school_id.id;
            this.getAvailableClass(this.form.school_id);

         },
        getAvailableClass(id) {
            axios
            .get(this.route('api.school_classes_new', {
                school_id: id,
            }))
             .then((res) => {
                this.loading = false
                this.classess = res.data.data
            })
            .catch((err) => {
                this.loading = false
            })
            this.loading = true

        },
        selectFile(){
            const elem = this.$refs.myFile;
            elem.click();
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
        uploadResult(){
            this.loading = true;
            // let form = new FormData
            let form = new FormData()
            form.append('file', this.file)

        //    return console.log(form)
            // form.append('filters{}', this.filters)


            axios({
                url: this.route('learners_enrollment.bece.script_distribution.admin.teacher-mapping.upload.upload_result'),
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
                            default:
                                this.$emit('resultUploaded');
                                toastr.success("Result uploaded Successfully");
                                this.closeMe();
                                break;
                        }

                    }
                this.loading = false;
                })
                .catch((err) => {
                    if(err.response.data.message) {
                        swal("Error", err.response.data.message, "error");
                    }
                    else {
                        this.$swal("Error", err.response.data.error, "error");
                    }
                this.loading = false;
            }).finally(() => {
                this.loading = false;

            });
        }
    },

    mounted() {
        // console.log(this.filters)
    },

}
</script>
