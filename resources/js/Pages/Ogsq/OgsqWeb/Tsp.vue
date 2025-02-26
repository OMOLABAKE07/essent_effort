<template>
  <div>
    <Nav />
    <section class="hero-section">
      <div
        class="top-50 start-50 translate-middle text-center text-white sub-hero"
      >
        <div class="row">
          <div class="col-12">
            <h1 class="hero-text">
              Become an Accredited Training Provider with Ogun Skills
              Qualification
            </h1>
          </div>
          <div class="col-12 d-flex justify-content-center flex-wrap">
            <a
              href="#"
              @click.prevent="scrollToTSP"
              class="btn btn-sm button m-1"
              >View TSP</a
            >
            <a :href="route('registration')" class="btn btn-sm button m-1"
              >Apply for TSP</a
            >
          </div>
        </div>
      </div>
    </section>
    <section class="keyresponsibility-section">
      <div class="row align-items-center">
        <div class="col-md-7 responsibility my-5">
          <h1
            class="mb-4"
            style="font-weight: bold; font-size: 45px; font-weight: 700"
          >
            Key Responsibilities of a Training Service Provider
          </h1>
          <div class="benefits mb-3">
            <div class="d-flex">
              <div class="m-3">
                <i
                  class="bi bi-check-circle-fill text-success me-2"
                  style="font-size: 18px"
                ></i>
              </div>
              <h5 class="mb-4" style="font-weight: 500; font-size: 22px">
                Deliver NSQ training in collaboration with industry partners.
                &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp;
                &nbsp; &nbsp; &nbsp; &nbsp;
              </h5>
            </div>
            <div class="d-flex">
              <div class="m-3">
                <i
                  class="bi bi bi-check-circle-fill text-success me-2"
                  style="font-size: 18px"
                ></i>
              </div>
              <h5 class="mb-4" style="font-weight: 500; font-size: 22px">
                Maintain high standards of internal and external quality
                assurance. &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp;
              </h5>
            </div>
            <div class="d-flex">
              <div class="m-3">
                <i
                  class="bi bi bi-check-circle-fill text-success me-2"
                  style="font-size: 18px"
                ></i>
              </div>
              <h5 class="mb-4" style="font-weight: 500; font-size: 22px">
                Register and assess candidates using approved methodologies.
                &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;
                &nbsp;&nbsp; &nbsp;&nbsp;
              </h5>
            </div>
            <div class="d-flex">
              <div class="m-3">
                <i
                  class="bi bi bi-check-circle-fill text-success me-2"
                  style="font-size: 18px"
                ></i>
              </div>
              <h5 class="mb-4" style="font-weight: 500; font-size: 22px">
                Provide regular updates and data to regulatory bodies. &nbsp;
                &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;
                &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp; &nbsp; &nbsp;&nbsp;
              </h5>
            </div>
            <div class="d-flex">
              <div class="m-3">
                <i
                  class="bi bi bi-check-circle-fill text-success me-2"
                  style="font-size: 18px"
                ></i>
              </div>
              <h5 class="mb-4" style="font-weight: 500; font-size: 22px">
                Ensure compliance with health, safety, and ethical standards
                &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;
                &nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
              </h5>
            </div>
          </div>
        </div>
        <div class="col-md-5 mx-0 responsibility-image p-5">
          <img
            src="/assets/images/ogsqimages/image-01.png"
            alt="NSQ Certification"
            class="img-fluid rounded-start-5"
          />
        </div>
      </div>
    </section>
    <section class="criteria">
      <div class="row align-items-center">
        <div class="col-md-7 criteria-text my-5">
          <h2 class="mb-2 mt-5">Eligibility Criteria</h2>
          <h1 style="font-weight: 700; font-size: 40px">
            To become a Training Service Provider under Ogun Skills
            Qualification
          </h1>
          <h4
            class="text-dark mt-3 mb-3"
            style="font-weight: 700; font-size: 22px"
          >
            You need to meet the following requirement
          </h4>
          <div class="d-flex">
            <div>
              <i
                class="bi bi-check-circle-fill text-white mx-3"
                style="font-size: 18px"
              ></i>
            </div>
            <h5 class="mb-4" style="font-weight: 500; font-size: 22px">
              Employ Qualified Quality Assuurance Assessors (QAA) and Internal
              Quality Assurance Managers (IQAM) with relevant training.
            </h5>
          </div>
          <div class="d-flex">
            <div>
              <i
                class="bi bi bi-check-circle-fill text-white mx-3"
                style="font-size: 18px"
              ></i>
            </div>
            <h5 class="mb-4" style="font-weight: 500; font-size: 22px">
              Develop strong industry liaison relationships for workplace
              assessment opportunities.
            </h5>
          </div>
          <div class="d-flex">
            <div>
              <i
                class="bi bi bi-check-circle-fill text-white mx-3"
                style="font-size: 18px"
              ></i>
            </div>
            <h5 class="mb-4" style="font-weight: 500; font-size: 22px">
              Ensure adequate facilities such as classrooms, libraries,
              counselling rooms, and ICT infrasctructure.
            </h5>
          </div>
          <div class="d-flex">
            <div>
              <i
                class="bi bi bi-check-circle-fill text-white mx-3"
                style="font-size: 18px"
              ></i>
            </div>
            <h5 class="mb-4" style="font-weight: 500; font-size: 22px">
              Provide secure storage and retrieval systems for learner
              documentation and evidence.
            </h5>
          </div>
          <div class="d-flex">
            <div>
              <i
                class="bi bi bi-check-circle-fill text-white mx-3"
                style="font-size: 18px"
              ></i>
            </div>
            <h5 class="mb-4" style="font-weight: 500; font-size: 22px">
              Have a robust process for internal quality assurance and
              continuous professional development (CPD) for trainers and
              assessors.
            </h5>
          </div>
          <div class="d-flex">
            <div>
              <i
                class="bi bi bi-check-circle-fill text-white mx-3"
                style="font-size: 18px"
              ></i>
            </div>
            <h5 class="mb-4" style="font-weight: 500; font-size: 22px">
              Partner with at least one approved Awarding Body (AB) for
              delivering NSQ qualifications.
            </h5>
          </div>
          <a :href="route('registration')" class="btn btn-lg button fs-3"
            >Register as TSP <i class="bi bi-arrow-right"></i
          ></a>
        </div>

        <div class="col-md-5">
          <img
            src="/assets/images/ogsqimages/criteria-img.png"
            style="border-radius: 20px; padding: 50px !important"
          />
        </div>
      </div>
    </section>
<section class="tables-section" id="approved-tsp-section">
  <div class="container py-5">
    <h1 class="mb-4 approved" style="font-size: 45px; font-weight: 700">
      Approved Training Service Providers in the State
    </h1>
    <div class="d-flex align-items-center">
      <div class="custom-filter-btn">
        <i class="bi bi-filter mx-1"></i> Filter
      </div>
      <div class="dropdown">
        <button
          class="custom-dropdown btn btn-success dropdown-toggle"
          type="button"
          id="dropdownMenuButton"
          data-toggle="dropdown"
          aria-haspopup="true"
          aria-expanded="false"
        >
          {{ selectedLga ? lgas.find(l => l.id === selectedLga)?.lganame || 'Search by LGA' : 'Search by LGA' }}
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
          <a class="dropdown-item" href="#" @click.prevent="filterByLga(null)">All LGAs</a>
          <a
            class="dropdown-item"
            href="#"
            v-for="lga in lgas"
            :key="lga.id"
            @click.prevent="filterByLga(lga.id)"
          >
            {{ lga.lganame }}
          </a>
        </div>
      </div>
    </div>
  </div>
  <div class="table-container d-flex justify-content-center m-5">
    <div class="table-responsive table-scroll" style="width: 80%; overflow-y: auto">
      <div v-if="isLoading" class="text-center my-3">Loading...</div>
      <table v-else class="table table-bordered">
        <thead style="font-size: 16px; font-weight: 700">
          <tr>
            <th class="p-3">#</th>
            <th class="p-3">Organization</th>
            <th class="p-3">Available Certification</th>
            <th class="p-3">LGA</th>
            <th class="p-3">Address</th>
            <th class="p-3">Phone</th>
            <th class="p-3">Coordinator Name</th>
          </tr>
        </thead>
      <tbody style="font-size: 16px; font-weight: 400">
          <tr v-for="(center, index) in trainingCenters" :key="center.id">
            <td class="p-3">{{ index + 1 }}</td>
            <td class="p-3">{{ center.org_name }}</td>
            <td class="p-3">{{ center.total_qualifications }}</td>
            <td class="p-3">{{ center.lga ? center.lga.lganame : 'N/A' }}</td>
            <td class="p-3">{{ center.address }}</td>
            <td class="p-3">{{ center.phone }}</td>
            <td class="p-3">
              {{ center.coordinator ? `${center.coordinator.fname} ${center.coordinator.lname}` : 'N/A' }}
            </td>
          </tr>
          <tr v-if="trainingCenters.length === 0">
            <td colspan="7" class="p-3 text-center">
              No training centers available {{ selectedLga ? 'for this LGA' : 'in the state' }}.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
    <Footer />
  </div>
</template>


<script>
import CustomButton from "./Partials/CustomButton.vue";
import Footer from "./Partials/Footer.vue";
import Nav from "./Partials/NavBar.vue";
import axios from 'axios';

export default {
  name: "LandingPage",
  components: {
    CustomButton,
    Footer,
    Nav,
  },
  data() {
    return {
      showBackToTop: false,
      trainingCenters: [],
      lgas: [],
      selectedLga: null,
      isLoading: false,
    };
  },
  mounted() {
    window.addEventListener("scroll", this.handleScroll);
    this.fetchTrainingCenters(); // Load all approved centers initially
    this.fetchLgas(); // Fetch LGAs for the dropdown
  },
  beforeUnmount() {
    window.removeEventListener("scroll", this.handleScroll);
  },
  methods: {
    handleScroll() {
      this.showBackToTop = window.scrollY > window.innerHeight;
    },
    scrollToTSP() {
      const target = document.getElementById("approved-tsp-section");
      if (target) {
        target.scrollIntoView({ behavior: "smooth" });
      }
    },
    scrollToTop() {
      window.scrollTo({ top: 0, behavior: "smooth" });
    },
async fetchTrainingCenters(filters = {}) {
  try {
    this.isLoading = true;
    const response = await axios.get('/ogsq/get_train_center', {
      params: {
        status: 'approve', // Always fetch approved centers
        ...filters, // Includes lga_id when provided
      },
    });
    this.trainingCenters = response.data.data.data || [];
  } catch (error) {
    console.error('Error fetching training centers:', error.response?.data || error.message);
    this.trainingCenters = [];
  } finally {
    this.isLoading = false;
  }
},
    async fetchLgas() {
      try {
        const response = await axios.get('/api/state/lgas2');
        this.lgas = response.data || [];
      } catch (error) {
        console.error('Error fetching LGAs:', error.response?.data || error.message);
        this.lgas = [];
      }
    },
    filterByLga(lgaId) {
      this.selectedLga = lgaId;
      this.fetchTrainingCenters(lgaId ? { lga_id: lgaId } : {});
    },
  },
};
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap");

body {
  font-family: "Poppins", sans-serif;
}

.hero-section {
  background: url("/assets/images/ogsqimages/backg-tsp.png") center/cover;
  min-height: 60vh;
  color: white;
  display: flex;
  text-align: center !important;
  justify-content: center;
  position: relative;
}

.hero-text {
  font-size: 65px;
  font-weight: 700;
  padding: 6.6%;
  font-family: Poppins, sans-serif;
}

.container {
  max-width: 85%;
}

.benefits {
  width: 75%;
}

.sub-hero {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  text-align: center;
  width: 100%;
}

.text-success {
  color: rgb(9, 110, 38);
}
.btn-outline-sucess:hover {
  background-color: rgb(9, 110, 38);
}

.button {
  background-color: white;
  border: none;
  color: rgb(17, 140, 51);
  padding: 23px 45px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 20px;
  font-weight: 600;
  margin: 4px 2px;
  cursor: pointer;
}

.btn-sm {
  background-color: white;
  border: none;
  color: rgb(17, 140, 51);
  padding: 10px 20px;
  font-size: 20px;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  text-align: center;
  max-width: 200px !important;
}

.button:hover {
  background-color: rgb(9, 110, 38);
  color: white;
}

.responsibility {
  padding-left: 7.5rem;
}

.keyresponsibility-section {
  background-color: rgb(247, 247, 247);
}

.key-text {
  width: 50%;
  margin: 0 12px 0 22px;
}

.criteria {
  background-color: rgb(17, 141, 52);
  color: white;
}

.criteria .row {
  display: flex;
  align-items: center;
  margin: 0;
  padding: 0;
}

.criteria .col-md-6:last-child {
  padding: 0;
  margin-left: auto;
}

.criteria img {
  width: 100%;
  object-fit: cover;
}

.criteria-text {
  padding-left: 7.5rem;
}

.tables-section {
  background-color: rgb(247, 247, 247);
}

.table thead th {
  background-color: rgb(230, 230, 230) !important;
  border-bottom: 1px solid black !important;
}

.table-hover tbody tr:hover {
  background-color: rgba(17, 140, 51, 0.1);
}

.criteria .row {
  overflow: hidden;
  max-width: 100%;
}

/* Custom styles for the filter button and dropdown */
.custom-filter-btn {
  color: #00796b;
  /* Green text */
  font-size: 18px;
  display: flex;
  align-items: center;
}

.custom-dropdown {
  border: 1px solid #00796b;
  /* Light border */
  border-radius: 8px;
  padding: 10px 15px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  background-color: #ffff;
  cursor: pointer;
  color: #00796b;
  font-size: 20px;
}

.custom-dropdown .dropdown-toggle::after {
  display: inline-block;
  margin-left: 0.255em;
  vertical-align: 0.255em;
  content: "";
  border-top: 0.3em solid;
  border-right: 0.3em solid transparent;
  border-bottom: 0;
  border-left: 0.3em solid transparent;
}

.dropdown-menu {
  min-width: 100%;
}

/* Responsive Sections */
@media screen and (max-width: 768px) {
  .key-text,
  .keyresponsibility-section .key-text,
  .criteria-text {
    width: 100%;
    margin: 0;
    text-align: left;
    order: 1;
    padding: 0 15px;
    margin-top: 0 !important;
  }

  .key-text h1 {
    margin-top: -25px !important;
    font-size: 25px !important;
  }

  .key-text h6 {
    font-size: 16.5px !important;
    line-height: 1.5;
    font-weight: 600;
  }

  .criteria-text h5 {
    font-size: 15px !important;
    line-height: 1.5;
    font-weight: 400;
  }

  .criteria-text h3 {
    font-size: 14px !important;
  }

  .criteria-text h1 {
    font-size: 24px !important;
  }
  .criteria-text h2 {
    font-size: 18px !important;
  }

  .keyresponsibility-section img,
  .criteria img {
    width: 100% !important;
    margin: 40px 0 10px 0 !important;
    border-radius: 20px;
    object-fit: cover;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    align-self: center;
  }

  .criteria {
    padding: 0 14px;
  }

  .criteria-text .button {
    width: 100% !important;
    margin-top: 20px;
    padding: 12px 20px;
    font-size: 15px !important;
    text-align: center;
  }

  .hero-section img {
    height: 40vh;
    object-fit: cover;
  }

  .hero-section .position-absolute {
    transform: translate(-50%, -50%) !important;
    width: 90%;
    padding: 0 15px;
  }

  .hero-section h1 {
    font-size: 20px;
    margin-bottom: 6px !important;
  }

  .hero-section .button {
    font-size: 14px !important;
    padding: 12px 20px;
    margin: 30px 0 0;
  }

  .sub-hero {
    width: 90%;
  }

  .hero-text {
    font-size: 25px;
  }

  .tables-section {
    padding: 0 14px;
  }

  .filter-btn + .dropdown {
    margin-left: -10px;
    /* Adjust this value as needed */
  }

  .responsibility {
    padding-left: 20px !important;
    font-size: 20px !important;
  }
  .responsibility h1 {
    font-size: 24px !important;
    padding: 20px !important;
    /* margin-bottom: 10px !important; */
  }
  .responsibility p {
    font-size: 18px !important;
    padding: 20px !important;
    list-style: 12px;
  }
  .approved {
    font-size: 24px !important;
  }
}

@media screen and (min-width: 768px) and (max-width: 1024px) {
  .responsibility,
  .keyresponsibility-section .responsibility,
  .criteria .row {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 20px;
    padding: 15px;
    margin: 0;
  }

  .key-text,
  .keyresponsibility-section .key-text,
  .criteria-text {
    width: 100%;
    margin: 0;
    text-align: left;
    order: 1;
    padding: 0 15px;
  }

  .key-text h1,
  .criteria-text h1 {
    font-size: 2rem !important;
    margin-bottom: 20px !important;
    line-height: 1.3;
  }

  .responsibility img,
  .keyresponsibility-section img,
  .criteria img,
  .col-md-5 img,
  .col-md-7 img {
    width: 100% !important;
    max-width: 100% !important;
    height: auto;
    object-fit: cover;
    border-radius: 20px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin: 15px 0;
  }

  .col-md-5,
  .col-md-7 {
    width: 100% !important;
    max-width: 100% !important;
    margin: 0;
    padding: 0;
  }

  .key-text .d-flex,
  .criteria-text .d-flex {
    align-items: center;
    margin-bottom: 15px;
    width: 100%;
  }

  .key-text .d-flex i,
  .criteria-text .d-flex i {
    font-size: 1.5rem;
    margin-right: 15px;
    color: rgb(17, 140, 51);
  }

  .key-text .d-flex h6,
  .criteria-text .d-flex h6 {
    font-size: 1.1rem;
    margin-bottom: 0;
  }

  .hero-section img {
    height: 50vh;
    object-fit: cover;
  }

  .hero-section .position-absolute {
    width: 90%;
    padding: 0 20px;
  }

  .hero-section h1 {
    font-size: 2.5rem !important;
    margin-bottom: 20px;
  }

  .hero-section .button {
    font-size: 1rem;
    padding: 12px 25px;
  }

  .criteria-text .button,
  .key-text .button {
    width: 100%;
    margin-top: 20px;
    padding: 12px 20px;
    font-size: 1rem;
    text-align: center;
  }
  .filter-btn + .dropdown {
    margin-left: -10px;
    /* Adjust this value as needed */
  }

  .responsibility {
    padding-left: 20px !important;
    font-size: 20px !important;
  }

  .responsibility h1 {
    font-size: 24px !important;
    padding: 20px !important;
    /* margin-bottom: 10px !important; */
  }

  .responsibility p {
    font-size: 18px !important;
    padding: 20px !important;
    list-style: 12px;
  }
}
</style>
