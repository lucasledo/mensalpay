export const appHelper = {

  /*
  |--------------------------------------------------------------------------
  | Convert ENUM / CONSTANT to Label
  |--------------------------------------------------------------------------
  */

  formatLabel(value) {

    if (!value) return ''

    return value
      .replace(/_/g, ' ')
      .toLowerCase()
      .replace(/\b\w/g, l => l.toUpperCase())
  },


  /*
  |--------------------------------------------------------------------------
  | Currency
  |--------------------------------------------------------------------------
  */

  formatCurrency(value) {

    if (!value) return 'R$ 0,00'

    return new Intl.NumberFormat('pt-BR', {
      style: 'currency',
      currency: 'BRL'
    }).format(value)

  },

  formatMoney(value) {
    return this.formatCurrency(value)
  },


  /*
  |--------------------------------------------------------------------------
  | CPF
  |--------------------------------------------------------------------------
  */

  formatCpf(value) {

    if (!value) return ''

    const v = value.replace(/\D/g, '')

    return v.replace(
      /(\d{3})(\d{3})(\d{3})(\d{2})/,
      '$1.$2.$3-$4'
    )

  }

}