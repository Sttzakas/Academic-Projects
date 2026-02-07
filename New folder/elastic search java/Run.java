
import java.util.Scanner ;

public class Run 
{
	public static void main(String[] args)
	{
		//Er1
		//make Connection
		Elastic elOb = new Elastic() ;
		//insertData
		
		
		//search request
		Scanner input = new Scanner(System.in) ;
		
		System.out.println("Please insert the String you want to search for : ");
		String mString = input.nextLine() ;
		
		elOb.makeGetRequestEr1("", mString);
		
		//Er2
	}
}
