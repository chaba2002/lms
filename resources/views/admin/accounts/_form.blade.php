<x-form-input name="name" label="Jina kamili" :required="true" :value="$account->name" />
<x-form-input name="phone" type="tel" label="Namba ya simu" :required="true"
              :value="$account->phone ? '0' . substr($account->phone, 3) : null" placeholder="0712 345 678" />
<x-form-input name="email" type="email" label="Barua pepe (hiari)" :value="$account->email" />