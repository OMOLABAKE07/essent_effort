<template>
    <div>
        <div class="main-card card">
            <div class="card-body">
                <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                />
                <form action="" @submit.prevent="saveStudent" enctype="multipart/form-data">
                    <div class="my-3">
                        <div class="row border-bottom">
                            <div class="text-center p-3 col-md-6 border-right">
                                <h4 class="">Step 1</h4>
                                <div class="py-2">
                                    <button type="button" class="btn btn-success"  @click.prevent="downloadGuardianTemplate">Download sample</button>
                                </div>
                            </div>
                            <div class="text-center p-3 col-md-6 ">
                                <h4 class="">Step 2</h4>
                                <div class="py-2">
                                    <button class="btn btn-info" @click.prevent="selectFile">Upload Parents data</button>
                                    <p style="margin-bottom: 2px !important">{{fileName}}</p>
                                        <p class="text-danger text-small" v-if="(fileName != '') && (fileExt !== 'vnd.openxmlformats-officedocument.spreadsheetml.sheet')">
                                            *Only Excel (.Xslx) files are allowed
                                        </p>
                                    <input type="file" class="form-control" name="" id="" @change="handleFile" :accept="fileType" ref="myFile" style="visibility:hidden">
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
            schools: [],
            filters:{},
            fileName: '',
            fileExt: '',
            fileType: '',
            loading: false,
        }
    },
    methods: {
        handleFile(e) {
            const file = e.target.files[0];
            const splittedFileType = file.type.split('/')[0];
            const splittedFileExt = file.type.split('/')[1];
            this.fileType = splittedFileType;
            this.fileExt = splittedFileExt;
            this.fileName = file.name;
            this.file = file
        },
        downloadGuardianTemplate() {
            this.loading = true;
            axios({
                    url: this.route("core.users.parents.downloadCsv"),
                    method: 'post',
                    data: {
                        school_id: this.form.school_id,
                    },
                    responseType: 'blob',
                }).then((response) => {
                     var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                     var fileLink = document.createElement('a');

                     fileLink.href = fileURL;
                     fileLink.setAttribute('download', 'student_file.xlsx');
                     document.body.appendChild(fileLink);

                     fileLink.click();
                }).finally(() => this.loading = false);
        },
        closeMe() {
            this.my_modal.hide("upload-student");
        },
        selectFile(){
            const elem = this.$refs.myFile;
            elem.click();
        },
    },
    mounted() {

    },
}
</script>
