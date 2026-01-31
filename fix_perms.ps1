powershell -NoProfile -Command @"
`$path = 'c:\Users\AISAH\OneDrive\Pictures\xampp\htdocs\ukk_sarana\public\storage\pengaduan'
`$acl = Get-Acl `$path
`$rule = `$acl.Access | Where-Object {`$_.IdentityReference -eq 'Everyone' -and `$_.AccessControlType -eq 'Deny'}
if (`$rule) {
    `$acl.RemoveAccessRule(`$rule) | Out-Null
    Set-Acl -Path `$path -AclObject `$acl
    Write-Host 'Permission updated - Deny rule removed'
} else {
    Write-Host 'No Deny rule found'
}
"@
