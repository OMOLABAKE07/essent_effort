<template>
    <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <!-- <form> -->
    <div class="card-body">
        <div class="row">
            <div v-if="errors !== ''" class=" alert alert-danger alert-dismissible col-md-12">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <p>{{errors.error}}</p>
                <!-- <ul>
                    <li v-for="err in errors" :key="err.error">{{err.error}}</li>
                </ul> -->
            </div>
            <div class="col-sm-12 pt-2">
                <div class="alert alert-info">
                    Please ensure you've entered all applicants score before upload
                </div>
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroupFileAddon01">{{formTitle}}</span>
                    </div>
                    <div class="custom-file">
                        <input
                        type="file"
                        class="custom-file-input"
                        id="inputGroupFile01"
                        aria-describedby="inputGroupFileAddon01"
                        @change="onFileChange"
                        :accept="fileType"
                        />
                        <label class="custom-file-label" for="inputGroupFile01">{{fileName}}</label>
                    </div>
                </div>
                <p class="text-danger text-small" v-if="(fileName != '') && (fileExt !== 'vnd.openxmlformats-officedocument.spreadsheetml.sheet')">
                    *Only Excel (.Xlsx) files are allowed
                </p>
            </div>
        </div>
    </div>
    <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm"
        :disabled="(fileName == '') || (fileExt !== 'vnd.openxmlformats-officedocument.spreadsheetml.sheet')" @click="uploadExcel">
            Upload
        </button>
    </div>
    <!-- </form> -->
  </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
    props: [
        'my_modal',
        'admId'
    ],
    components: {
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading
    },
    // metaInfo() {
    //     return {
    //         title: "Tams Basic - Upload Result"
    //     };
    // },
    data() {
        return {
            loading: false,
            formTitle: "Result Upload",
            fileName: '',
            fileType:'',
            fileExt: '' ,
            file:'' ,
            errors: '',
            newFile: '',
            loading_text:'',
        }
    },
    methods: {
        uploadExcel(){
            this.loading = true;
            this.loading_text = 'Uploading Bece Result Please Wait ...'
            let form = new FormData();
            form.append('admissionId', this.admId)
            form.append('file', this.newFile)
            axios({
                url: route('learners_enrollment.bece.client.uploadTemplate'),
                method: 'post',
                data: form
                })
                .then((response) => {
                    this.loading = false;
                    if(response.status == 250){
                        this.errors = response.data;
                    }
                    else {
                       this.$emit('student-imported')
                        toastr["success"]("Result Upload Successful", "success");
                        this.loading_text = ""
                        this.closeMe();
                    }
                })
                .catch((err) => {
                    //handle error
                    this.loading = false;
                    this.$swal("Error", err.response.data.error, "error");
            });
        },
        closeMe() {
            this.my_modal.hide("upload-result");
        },
        ////////function to convert file to base64, show file name
        onFileChange(e) {
            const file = e.target.files[0];
            const splittedFileType = file.type.split('/')[0];
            const splittedFileExt = file.type.split('/')[1];
            this.fileType = splittedFileType;
            this.fileExt = splittedFileExt;
            //////variable to preview image (image local url)
            this.url = URL.createObjectURL(file);
            //////variable to show image name
            this.fileName = file.name;
            this.newFile = file;
        }
    },
    mounted() {
    }
}
</script>
<style scoped>

</style>
