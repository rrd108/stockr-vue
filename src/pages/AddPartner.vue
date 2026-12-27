<template>
  <div class="small-12 large-6 columns content">
    <h3>Új partner</h3>
    <div class="callout success" v-show="isSaved">
      <h5>{{ name }} elmentve</h5>
      <p>
        <a @click.prevent="initializeForm"><i class="fi-plus"> Új partner </i></a>
      </p>
    </div>
    <form @submit.prevent="addPartner" v-show="!isSaved">
      <fieldset>
        <label for="name"> Partner </label>
        <input type="text" v-model="name" required="required" />

        <label for="group"> Csoport </label>
        <select v-model="group" required="required">
          <option v-for="group in groups" :key="group.id">
            {{ group.name }}
          </option>
        </select>

        <label for="sales_margin"> Fix árrés % (az innen beszerzett termékek eladási ára, üresen a csoport %) </label>
        <input type="number" step="0.01" id="sales_margin" v-model="salesMargin" />

        <label for="size"> Irsz </label>
        <input type="text" v-model="zip" />

        <label for="size"> Város </label>
        <input type="text" v-model="city" />

        <label for="size"> Cím </label>
        <input type="text" v-model="address" />

        <label for="taxnumber">Adószám</label>
        <input type="text" v-model="taxnumber" />

        <label for="size"> SzámTelefon </label>
        <input type="text" v-model="phone" />

        <label for="size"> Email </label>
        <input type="email" v-model="email" />
      </fieldset>
      <button class="button" type="submit">
        <i class="fi-check"> Ment </i>
      </button>
    </form>
  </div>
</template>

<script>
  import axios from 'axios'
  import { useStockrStore } from '@/stores'

  export default {
    name: 'AddPartner',

    data() {
      return {
        store: null,
        address: '',
        city: '',
        email: '',
        group: '',
        isSaved: false,
        name: '',
        phone: '',
        salesMargin: '',
        taxnumber: '',
        zip: '',
      }
    },

    // validations: {
    //   name: { required },
    //   group: { required },
    // },

    computed: {
      groups() {
        return this.store ? this.store.groups : []
      },
    },

    created() {
      this.store = useStockrStore()
    },

    methods: {
      addPartner() {
        const selectedGroup = this.groups.find(group => group.name == this.group)
        let data = {
          company_id: this.store.company.id,
          address: this.address,
          city: this.city,
          email: this.email,
          group_id: selectedGroup.id,
          name: this.name,
          phone: this.phone,
          sales_margin: this.salesMargin === '' || this.salesMargin === null ? null : this.salesMargin,
          taxnumber: this.taxnumber,
          zip: this.zip,
        }
        let data4vue = {
          group: selectedGroup,
        }

        axios
          .post(import.meta.env.VITE_API_URL + 'partners.json?company=' + this.store.company.id, data, this.store.tokenHeader)
          .then(response => {
            if (response.data.partner.id) {
              this.isSaved = true
              this.store.partners.push({
                ...response.data.partner,
                ...data4vue,
              })
            }
          })
          .catch(error => console.log(error))
      },
      initializeForm() {
        // TODO
        this.address = this.city = this.email = this.group = this.name = this.phone = this.salesMargin = this.zip = ''
        this.isSaved = false
      },
    },
  }
</script>

<style></style>
