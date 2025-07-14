<template>
    <div>
        <VueElementLoading :active="regLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row">
            
            <div class="col-12">
                <table class="table table-sm table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject</th>
                            <th>Session</th>
                            <th>Term</th>
                            <th>Status</th>
                            <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                         <tr v-for="(reg, index) in currentStudent.subjects" :key="index">
                            <td>{{ index + 1 }}</td>
                            <td>{{ reg.subject.subject_name }}</td>
                            <td>{{ currentStudent.session_term.session.session_name }}</td>
                            <td>{{ currentStudent.session_term.term.term_name }}</td>
                            <td>{{ reg.subject.status }}</td>
                            <td class="text-center">
                                    <i
                                        class="text-danger fa fa-trash fa-1x"
                                        @click="removeRec(index, reg)"
                                        style="cursor:pointer;"
                                    ></i>
                                </td>
                       </tr>
                        
                    </tbody>
                </table>
            </div>
        </div>
        <div class="d-block text-right card-footer mt-4">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Close</button>
            <button type="button" class="mr-2 btn btn-primary btn-sm" @click="updateSubjects()">Update</button>
        </div>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
    props: {
        currentStudent: {},
        my_modal: Object
    },
    components: {
        VueElementLoading,
    },
    data() {
        return {
            regLoading: false,
            registration: {},
            query: "",
            subjects: [],
            session: '',
            term: '',
            user: '',
            deletedSubjects: []
        }
    },
    methods: {
       
        // function to close modal
        closeMe() {
            this.my_modal.hide("registered-courses");
        },

        removeRec(id, subject) {
            this.currentStudent.subjects.splice(id, 1);
            if (subject.registration_id != undefined) {
                this.deletedSubjects.push(subject);
            }
        },

        updateSubjects() {

            this.loading = true;
            this.$swal({
                icon: "warning",
                title: "Update Subjects",
                text: "Are you sure you want to perform this operation?",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {


                    axios({
                        method: 'post',
                        url: this.route("core.structure.registration.updateSubjectForStudent"),
                        data: {
                            // subjId: this.currentStudent.subject.id,
                            deletedRecord: this.deletedSubjects,
                            regId: this.currentStudent.registration_id,
                            UserId: this.currentStudent.user.id,
                            className: this.currentStudent.class_name,
                        }
                    })

                        .then((res) => {
                            this.$swal("Success", "Operation Successful", "success");
                            this.$inertia.reload({
                                method: "get",
                                data: {},
                                preserveState: false,
                                preserveScroll: false,
                                only: [],
                            });

                            this.$emit("deleted");
                            this.closeMe()
                        })
                        .catch((error) => {
                            this.$swal("Error", error, "error");
                            this.loading = false;
                            this.errored = true;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.loading = false;
                }
            });
        },
    },
    mounted() {
        
    }

}
</script>

<style scoped></style>