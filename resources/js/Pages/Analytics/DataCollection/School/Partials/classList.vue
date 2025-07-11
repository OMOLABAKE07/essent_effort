<template>
    <div>
        <div>
            <VueElementLoading :active="downloadLoading" spinner="line-scale" color="var(--primary)" />
            <div>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">LastName</th>
                            <th scope="col">FirstName</th>
                            <th scope="col">MiddleName</th>
                            <th scope="col">Sex</th>
                            <th scope="col">View Profile</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(student, index) in downloadData.data" :key='index'>
                            <th scope="row">{{index + 1}}</th>
                            <td>{{student.lname}}</td>
                            <td>{{student.fname}}</td>
                            <td>{{student.mname}}</td>
                            <td>{{student.sex}}</td>
                            <td>
                                <inertia-link type="button" target="_blank" class="btn btn-primary" :href="`/profile/${student.user_id}`">
                                    View Profile
                                </inertia-link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div>

            <div class="pagination_style">
                <pagination class="pagination_style" :links="downloadData.links"
                    v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
        </div>
    </div>
</template>
  
<script>
import VueElementLoading from 'vue-element-loading'
import VueMask from 'v-mask'
import toastr from 'toastr'
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import Pagination from "@/Layout/Components/Pagination";


export default {
    props: ['currentClass', 'user_data'],
    // props:[
    //     'my_modal','searchResult','searchFilter','searchType'
    // ],
    components: {
        VueMask,
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
        Pagination
    },
    data() {
        return {
            loading: false,
            users: '',
            my_modal: Object,
            filters: {},
            downloadData: {},
            downloadLoading: false

        }
    },

    methods: {
        closeMe() {
            this.my_modal.hide("show_data");
        },
        getNextPage(k) {
            this.get_student_details(k)
        },
        get_student_details(url = false) {
            this.downloadLoading = true;
            this.filters.lga_id = "none";
            this.filters.class_id = this.currentClass.class_id;
            this.filters.gender = 'total';
            this.filters.school_id = this.user_data;
            this.filters.session_term_id = this.$page.props.active_session.id;
            //   this.filters.lga_id = this.lga_id;

            let uri = url ? url : "/datacollection/admin/student/get_school_student_details";
            axios({
                url: uri,
                method: 'post',
                data: {
                    filters: this.filters,
                },
            })
                .then((res) => {
                    this.downloadData = res.data.details
                })
                .catch((err) => { })
                .finally(() => {
                    this.downloadLoading = false;
                });
        },
       
    },



    created() {

    },

    mounted() {
        this.get_student_details()
    },
}
</script>
  
<style>

</style>
  