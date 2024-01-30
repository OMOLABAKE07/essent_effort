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
                <form action="" @submit.prevent="uploadStudentData" enctype="multipart/form-data">
                    <h4 class="text-center mb-2">Step 1</h4>
                    <h5 v-if="this.$page.props.auth.user.user_type_id == 1">Select a school</h5>
                    <div class="border-bottom py-4">
                         <div class="row" v-if="this.$page.props.auth.user.user_type_id == 1">
                            <div class="col-md-4 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text">School LGA</span>
                                    </div>
                                    <select
                                        class="form-control custom-select"
                                        v-model="filters.lga"
                                        @change="getSchool(filters);"
                                    >
                                    <option value="">--Choose LGA--</option>
                                    <option v-for="lga in lgas" :value="lga.id" :key="lga.id">{{lga.lganame}}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text">School Category</span>
                                    </div>
                                    <select
                                    class="form-control custom-select"
                                    v-model="filters.category"
                                    @change="getSchool(filters);"
                                    >
                                    <option value="">--Choose Category--</option>
                                    <option value="public">Public</option>
                                    <option value="private">Private</option>
                                    </select>
                                </div>
                            </div>
                             <div class="col-md-4 mb-2" >
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text">School Type</span>
                                    </div>
                                    <select
                                    class="form-control custom-select"
                                    v-model="filters.school_type"
                                    @change="getSchool(filters);"
                                    >
                                    <option value="">--Choose Category--</option>
                                    <option v-for="sch_t in school_type" :value="sch_t.id" :key="sch_t.id">{{sch_t.type}}</option>
                                    </select>
                                </div>
                            </div>
                             <div class="col-md-8 mb-2" >
                              <v-select label="school_name"  v-model="filters.school_id" :options="schools" @input="showSchoolInfo(filters);"></v-select>
                            </div>
                            <div class="col-md-4" >
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text">Class</span>
                                    </div>
                                    <select
                                    class="form-control custom-select"
                                    v-model="form.class_programme"
                                    >
                                    <option value="">--Choose--</option>
                                    <option v-for="(cl, i) in classess" :key="i" :value="cl">{{cl.class_name}}  ({{cl.prog_name}})</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row" v-else>
                            <div class="col-md-12" >
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text">Class</span>
                                    </div>
                                    <select
                                    class="form-control custom-select"
                                    v-model="form.class_programme"
                                    >
                                    <option value="">--Choose--</option>
                                    <option v-for="(cl, i) in classess" :key="i" :value="cl">{{cl.class_name}} ({{cl.prog_name}} )</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="my-3">
                        <div class="row">
                            <div class="text-center p-3 col-md-6 border-right">
                                <h4 class="">Step 2</h4>
                                <div class="py-2">
                                    <button type="button" class="btn btn-success" :disabled="!form.school_id"  @click.prevent="downloadStudentsTemplate">Download sample</button>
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
                                    <button class="btn btn-info" @click.prevent="selectFile"><i class="fa fa-upload mr-2"></i> Upload student data</button>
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
            filters:{},
            classess: [],
            fileName: '',
            fileExt: '',
            fileType: '',
            file: '',
            loading: false,
            errors:[],
            school_typ:'',
            school_category:'',
            user_type:''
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
                // console.log(res.data.data)
                if(this.user_type != 1)  {
                    if(this.school_typ == 1){
                        this.classess = res.data.data.filter(el=>{
                            if (el.id == 1 || el.id == 2 || el.class_name == "PRY 1"){
                                return true;
                            }
                        })
                    }
                }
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
            if(fileExt != 'vnd.openxmlformats-officedocument.spreadsheetml.sheet') {

            }
        },
        uploadStudentData(){
            this.loading = true;
            let form = new FormData()
            form.append('file', this.file)
            axios({
                url: this.route('core.users.students.upload-multiple-student'),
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
                                this.$emit('student-uploaded');
                                toastr.success("Student uploaded Successfully");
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

            }).finally(() => {
                this.loading = false;

            });
        },
    },

    mounted() {
        if (this.$page.props.auth.user.user_type_id !== 1) {
            this.getAvailableClass(this.$page.props.auth.school.id)
            this.form.school_id = this.$page.props.auth.school.id
        }
        this.user_type = this.$page.props.auth.user.user_type.id
        this.school_category = this.$page.props.auth.school.school_category
        this.school_typ = this.$page.props.auth.school.school_type_id
    },

}
</script>
